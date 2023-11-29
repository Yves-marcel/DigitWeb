<div class="portfolio-inner-item-2 mb-40">
    <div class="portfolio-inner-thumb-2">
       <img src="{{ str_contains($item->cover, 'http') ? $item->cover : asset('/storage/'. $item->cover) }}" alt="{{ $item->name }}">
    </div>
    <div class="portfolio-inner-content-2">
       <div class="portfolio-inner-title-2"><a href="{{ route('studies-cases.read', ['slug' => $item->slug]) }}" style="line-height: initial;">{{ mb_strimwidth($item->name, 0, 40, '...') }}</a></div>
       <div class="portfolio-inner-tag-2">
          <a>{{ $item->product->name }}</a>
          <a>{{ $item->sector->name }}</a>
       </div>
    </div>
 </div>
