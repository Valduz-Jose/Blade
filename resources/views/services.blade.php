@extends('layouts.landing')

@section('title','Services')

@section('content')
  <h1>Services</h1>
  @component('_components.card')
      @slot('title','service1')
      @slot('content','Lorem ipsum dolor sit amet.')
  @endcomponent
  @component('_components.card')
      @slot('title','service2')
      @slot('content','Lorem Ipsum')
  @endcomponent
  @component('_components.card')
      @slot('title','service3')
      @slot('content','Lorem ipsum dolor sit amet.')
  @endcomponent
  @component('_components.card')
      @slot('title','service2')
      @slot('content','Lorem Ipsum')
  @endcomponent
  @component('_components.card')
      @slot('title','service1')
      @slot('content','Lorem ipsum dolor sit amet.')
  @endcomponent
  @component('_components.card')
      @slot('title','service2')
      @slot('content','Lorem Ipsum')
  @endcomponent
@endsection

