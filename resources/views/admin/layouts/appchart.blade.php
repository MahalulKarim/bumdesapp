<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin POS</title>
   <meta name="csrf-token" content="{{ csrf_token() }}">
    
 @if($globalProfile && $globalProfile->logo)
     <!-- Favicons -->
        <link href="{{ asset('logo/' . $globalProfile->logo)??'-' }}" rel="icon">
        <link href="{{ asset('logo/' . $globalProfile->logo)?? '-' }}" rel="apple-touch-icon">
                        
    @else
                       
    @endif
    


  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/app.css')}}">
  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/app-dark.css')}}">
  <link rel="stylesheet" href="{{asset('asset/assetadmin/compiled/css/iconly.css')}}">

  <!-- Masukkan di dalam @push('styles') atau di elemen <head> -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

</head>

<body>
    <script src="{{ asset('asset/assetadmin/static/js/initTheme.js')}}"></script>
    <div id="">
       
       
       
        @yield('content')
    </div>
    <script src="{{ asset('asset/assetadmin/static/js/components/dark.js')}}"></script>
    <script src="{{ asset('asset/assetadmin/extensions/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
    
    
    <script src="{{ asset('asset/assetadmin/compiled/js/app.js')}}"></script>
    

    
<!-- Need: Apexcharts -->
{{-- <script src="{{ asset('asset/assetadmin/extensions/apexcharts/apexcharts.min.js')}}"></script> --}}
{{-- <script src="{{ asset('asset/assetadmin/static/js/pages/dashboard.js')}}"></script> --}}

</body>

</html>