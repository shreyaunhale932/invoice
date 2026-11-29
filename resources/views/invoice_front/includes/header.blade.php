<head>
    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PDMZ579N"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>
    <!-- End Google Tag Manager -->

    <meta charset="utf-8">

    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="icon"
      type="image/x-icon"
      href="{{ asset('front_assets/img/favicon.jpg') }}">

    <title>{{ $pageSeo?->title ?? trim($__env->yieldContent('title', 'Jewelerp')) }}</title>
    @if ($pageSeo?->description)
        <meta name="description" content="{{ $pageSeo->description }}">
    @else
        <meta name="description" content="">
    @endif
    @if ($pageSeo?->keywords)
        <meta name="keywords" content="{{ $pageSeo->keywords }}">
    @endif
    @if ($pageSeo?->canonical_url)
        <link rel="canonical" href="{{ $pageSeo->canonical_url }}">
    @endif

    <meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon"
          type="image/x-icon"
          href="{{ asset('favicon.ico') }}">



    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet"> -->


    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->


    <!-- Your Custom CSS -->
   <link rel="stylesheet"
      href="{{ asset('front_assets/style/style.css') }}">

<!-- fonts -->
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<!-- <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">