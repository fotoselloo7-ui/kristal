@if($links = $site->socialLinks())
<div class="social-links {{ $class }}" role="group" aria-label="{{ $site->locale === 'tr' ? 'Sosyal medya hesapları' : 'Social media' }}">
    @foreach($links as $link)
        <a class="social-{{ $link['network'] }}" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link['label'] }}"><x-site-icon :name="$link['network']" /></a>
    @endforeach
</div>
@endif
