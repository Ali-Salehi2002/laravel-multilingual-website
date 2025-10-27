@extends('admin.master')

@section('content')
    <!-- Breadcrumb -->
    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
        <div class="px-2 sm:px-3 pt-2">
            <x-breadcrumb :items="$breadcrumbs" />
        </div>
    @endif
    
    {{ $slot }}				
@endsection

@section('script')
	{{ $script ?? '' }}		
@endsection