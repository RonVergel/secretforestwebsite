@extends('layouts.website')

@section('content')
    @include('website.home-contents.hero')
    @include('website.home-contents.amenities')
    @include('website.home-contents.booking-inclusions')
    @include('website.home-contents.amenity-booking')
    @include('website.home-contents.stays')
    @include('website.home-contents.about')
@endsection
