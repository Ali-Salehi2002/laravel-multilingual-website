@extends('admin.master')

@section('content')
    <div class="container-fluid p-0">
		{{ $slot }}				
	</div>
@endsection

@section('script')
	{{ $script ?? '' }}		
@endsection