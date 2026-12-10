#!/usr/bin/env bash
# cPanel Terminal üzerinde ilk kurulum. Parolalar yalnız bu ekranda, gizli satırlara yazılır;
# dosyaya yalnız sunucudaki .env (veritabanı) ve veritabanındaki parola özeti (yönetici) olarak kaydedilir.
# Tekrar çalıştırılabilir: var olan .env, veritabanı, yönetici ve cron satırı yeniden oluşturulmaz.
#
# Kullanım: bash deploy/server-setup.sh alanadi.com yonetici@alanadi.com
set -euo pipefail

DOMAIN="${1:?Kullanım: bash deploy/server-setup.sh alanadi.com yonetici@alanadi.com}"
ADMIN_EMAIL="${2:?Yönetici e-postasını ikinci parametre olarak yazın}"
APP="$(cd "$(dirname "$0")/.." && pwd)"
PHP="${PHP_BIN:-$(command -v php)}"
cd "$APP"

say() { printf '\n== %s\n' "$1"; }
fail() { printf '\nDURDU: %s\n' "$1" >&2; exit 1; }
api() { local out; out="$(uapi "$@")" || return 1; printf '%s\n' "$out" | grep -qE '^ +status: 1$' || { printf '%s\n' "$out" >&2; return 1; }; printf '%s\n' "$out"; }
encode() { VALUE="$1" "$PHP" -r 'echo rawurlencode(getenv("VALUE"));'; }

say "PHP denetimi"
"$PHP" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || fail "PHP 8.3 veya üzeri gerekir."
missing() {
    for ext in curl dom fileinfo gd intl mbstring openssl pdo_mysql xml xmlwriter zip; do
        "$PHP" -r "exit(extension_loaded('$ext') ? 0 : 1);" || printf '%s ' "$ext"
    done
}
need="$(missing)"
if [ -n "$need" ]; then
    command -v selectorctl >/dev/null || fail "Eksik PHP eklentileri: $need"
    version="$("$PHP" -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
    echo "Eksik eklenti: $need"
    echo "Bu, hosting hesabınızın PHP $version ayarına eklenir; mevcut eklentiler kapatılmaz."
    read -rp "Eklensin mi? [e/H] " answer
    [ "$answer" = "e" ] || [ "$answer" = "E" ] || fail "Eklentiler açılmadan kurulum yapılamaz."
    selectorctl --enable-user-extensions="$(echo $need | tr ' ' ',')" --version="$version"
    [ -z "$(missing)" ] || fail "Eklenti etkinleşmedi: $(missing)"
fi
echo "Tamam."

say "Veritabanı ve .env"
if [ ! -f .env ]; then
    prefix="$(id -un)_"
    DB="${prefix}kristal"
    if api Mysql list_databases | grep -qE "database: ${DB}\$"; then
        fail "$DB veritabanı zaten var ama .env yok. Eski .env dosyasını geri koyun veya veritabanını cPanel'den kontrol edin."
    fi
    echo "Veritabanı ve kullanıcı adı: $DB"
    echo "Kullanıcı için parola yazın. Boş bırakıp Enter'a basarsanız rastgele üretilir ve ekrana yazılmaz."
    read -rsp "Veritabanı parolası: " DB_PASS; echo
    [ -n "$DB_PASS" ] || DB_PASS="$("$PHP" -r 'echo "Kg9-".bin2hex(random_bytes(16))."-Zx";')"
    api Mysql create_user name="$DB" password="$(encode "$DB_PASS")" >/dev/null || fail "Veritabanı kullanıcısı oluşturulamadı (parola zayıf olabilir)."
    api Mysql create_database name="$DB" >/dev/null || fail "Veritabanı oluşturulamadı."
    api Mysql set_privileges_on_database user="$DB" database="$DB" privileges="$(encode 'ALL PRIVILEGES')" >/dev/null || fail "Yetki verilemedi."

    read -rp "NetVera lisans ürün kodu [netvera-corporate-cms]: " PRODUCT
    PRODUCT="${PRODUCT:-netvera-corporate-cms}"

    DB="$DB" DB_PASS="$DB_PASS" DOMAIN="$DOMAIN" ADMIN_EMAIL="$ADMIN_EMAIL" PRODUCT="$PRODUCT" "$PHP" -r '
        $quote = fn (string $v) => "\"".addcslashes($v, "\\\"$")."\"";
        $set = [
            "APP_ENV" => "production", "APP_DEBUG" => "false", "APP_URL" => "https://".getenv("DOMAIN"),
            "DB_DATABASE" => getenv("DB"), "DB_USERNAME" => getenv("DB"), "DB_PASSWORD" => $quote(getenv("DB_PASS")),
            "DB_HOST" => "localhost", "SESSION_SECURE_COOKIE" => "true", "KRISTAL_INDEXING" => "true",
            "KRISTAL_INQUIRY_RECIPIENT" => getenv("ADMIN_EMAIL"), "NETVERA_LICENSE_PRODUCT" => $quote(getenv("PRODUCT")),
        ];
        $env = str_replace("\r\n", "\n", file_get_contents(".env.example"));
        foreach ($set as $key => $value) {
            $line = $key."=".$value;
            $env = preg_replace_callback("/^".$key."=.*$/m", fn () => $line, $env, 1, $found);
            if (! $found) { $env = rtrim($env)."\n".$line."\n"; }
        }
        umask(0077);
        file_put_contents(".env", $env);
    '
    unset DB_PASS
    chmod 600 .env
    "$PHP" artisan key:generate --force
else
    echo ".env zaten var, değiştirilmedi."
fi

say "Tablolar ve başlangıç içeriği"
"$PHP" artisan migrate --seed --force
[ -e public/storage ] || "$PHP" artisan storage:link
"$PHP" artisan kristal:blog-import

say "Dosya izinleri ve sunucu ayarı"
chmod -R u+rwX storage bootstrap/cache
chmod 700 storage/app/private
original="$APP/.hosting-original/htaccess"
if [ -f "$original" ] && ! grep -q 'cPanel-generated' public/.htaccess; then
    { echo; cat "$original"; } >> public/.htaccess
fi
if ! grep -q 'R=301' public/.htaccess; then
    printf '<IfModule mod_rewrite.c>\n    RewriteEngine On\n    RewriteCond %%{HTTPS} !=on\n    RewriteCond %%{REQUEST_URI} !^/\\.well-known/\n    RewriteRule ^ https://%%{HTTP_HOST}%%{REQUEST_URI} [R=301,L]\n</IfModule>\n\n' | cat - public/.htaccess > public/.htaccess.new
    mv public/.htaccess.new public/.htaccess
fi
"$PHP" artisan view:cache

say "Yönetici hesabı"
if "$PHP" -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(App\Models\User::where("is_admin", true)->exists() ? 0 : 1);'; then
    echo "Yönetici zaten var."
else
    echo "Giriş e-postası: $ADMIN_EMAIL"
    until "$PHP" artisan kristal:admin --name="Yönetici" --email="$ADMIN_EMAIL"; do echo "Tekrar deneyin."; done
fi

say "Zamanlanmış görev"
if crontab -l 2>/dev/null | grep -qF "cd $APP &&"; then
    echo "Zaten tanımlı."
else
    mkdir -p .hosting-original
    crontab -l > .hosting-original/crontab 2>/dev/null || true
    { cat .hosting-original/crontab; echo "*/15 * * * * cd $APP && $PHP artisan schedule:run >/dev/null 2>&1"; } | crontab -
    echo "Eklendi. Önceki liste: $APP/.hosting-original/crontab"
fi

say "Kurulum bitti"
echo "1) https://$DOMAIN/admin adresine $ADMIN_EMAIL ile girin."
echo "2) Lisans Yönetimi ekranında lisans anahtarını etkinleştirin. Etkinleşene kadar ziyaretçi sayfaları kapalıdır."
