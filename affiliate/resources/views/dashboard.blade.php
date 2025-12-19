@extends('layouts.app')
@section('title')
    Dashboard
@stop
@section('content')

    <div class="row flex-between-center g-0">
      <div class="col-auto">
      </div>
      <div class="col-auto mb-3">
      </div>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-sm-6 col-md-4">
        <div class="card overflow-hidden" style="min-width: 12rem">
          <div class="bg-holder bg-card" style="background-image:url(assets/img/icons/spot-illustrations/corner-1.png);">
          </div>
          <div class="card-body position-relative">
            <h6>Total Users</h6>
            <div class="display-4 fs-4 mb-2 fw-normal font-sans-serif text-warning" data-countup='{"endValue":1,"decimalPlaces":0,"suffix":""}'>1</div>
            <a class="fw-semi-bold fs--1 text-nowrap" href="">See all<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
          </div>
        </div>
      </div>
    </div>
@endsection

@section('script')

<script src="{{asset('assets/js/flatpickr.js')}}"></script>

<script>
  $(document).ready(function () {
      $('#DateFilter').on('change',function() {
          if(this.value != "https://cms.mymotion.ai/Dashboard/custom" || this.value != "http://cms.mymotion.ai/Dashboard/custom"){
            window.location.href=this.value
          }else{
            $('#customBox').show();
          }
        });

        $('#Search').on('click',function() {
          var selecteddate = $('#timepicker3').val().replace(/\//g, '-');
          if(selecteddate == ""){
            $('#timepicker3').focus();
          }else{
            window.location.href="https://cms.mymotion.ai/Dashboard/custom/"+selecteddate
          }

        });
  });
</script>

@stop