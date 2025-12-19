@extends('layouts.app')
@section('title')
  View Articles
@stop
@section('content')


<div class="card mb-3">
  <div class="bg-holder d-none d-lg-block bg-card" style="background-image:url(../assets/img/icons/spot-illustrations/corner-4.png);"></div>
  <!--/.bg-holder-->
  <div class="card-body position-relative">
    <div class="row">
      <div class="col-lg-8">
        <h3>{{ $article->title }}</h3>
        <p class="mb-0">{{ $article->short_description }}</p>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">

    <div>
      <img width="250" src="{{ $article->featured_image }}" />
    </div>

    <div >
      {!! $article->description !!}
    </div>

  </div>

  <div class="card-footer bg-light">
    <div class="font-weight-bold">
      Words Count: {{ str_word_count($article->description) }}
    </div>

  </div>
</div>

@endsection

@section('script')
    <script>
      var options = {
        valueNames: ["id","name","status"]
      };

      var userList = new List('customersTable', options);    
  </script>
@endsection
