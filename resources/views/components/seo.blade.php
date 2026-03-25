{{-- The only thing SEO cares about is what's in the head --}}
<title>{{ $title }}</title>

<!-- Standard SEO -->
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $url }}" />

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $url }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
@if($imageUrl)
<meta property="og:image" content="{{ $imageUrl }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $url }}">
<meta property="twitter:title" content="{{ $title }}">
<meta property="twitter:description" content="{{ $description }}">
@if($imageUrl)
<meta property="twitter:image" content="{{ $imageUrl }}">
@endif 