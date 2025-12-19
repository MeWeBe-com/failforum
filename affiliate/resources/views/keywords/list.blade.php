@extends('layouts.app')
@section('title')
  Keywords
@stop
@section('content')


<div class="card mb-3" id="customersTable" data-list='{"valueNames":["id","company_name","fullname","email","role"],"page":10,"pagination":true}'>
    <div class="card-header">
      <div class="row flex-between-center">
        <div class="col-4 col-sm-auto d-flex align-items-center pe-0">
          <h5 class="fs-0 mb-0 text-nowrap py-2 py-xl-0 me-3">{{ "Keywords" }}</h5>
        </div>
        <div class="col-8 col-sm-auto text-end ps-2">
          <a class="btn btn-falcon-default btn-sm" href="{{ route('CreateKeyword') }}">
            <span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span>
            <span class="d-none d-sm-inline-block ms-1">New</span>
          </a>
        </div>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-sm table-striped fs--1 mb-0 overflow-hidden">
          <thead class="bg-200 text-900">
            <tr>
              <th class="pe-1 align-middle white-space-nowrap" >ID</th>
              <th class="pe-1 align-middle white-space-nowrap" >Keyword</th>
              <th class="pe-1 align-middle white-space-nowrap" >Status</th>
              <th class="align-middle no-sort"></th>
            </tr>
          </thead>
          <tbody class="list" id="table-customers-body">
           @foreach ($keywords as $keyword)
             
            <tr class="btn-reveal-trigger">
              <td class="id align-middle white-space-nowrap py-2">
                {{ $keyword->id }}
              </td>
              <td class="name align-middle white-space-nowrap py-2">
                  <div class="d-flex d-flex align-items-center">
                    <div class="flex-1">
                      <h5 class="mb-0 fs--1">
                        {{ $keyword->keywords }}
                      </h5>
                    </div>
                  </div>
              </td>

              <td class="role align-middle white-space-nowrap py-2">
                <?php if($keyword->status == '0'){ ?>
                    <a class="btn-sm btn-success" href="{{ route('AddNewArticle',$keyword->id) }}">Generate</a>
                <?php  }else{ echo 'Completed';}?>
              </td>
              
              <td class="align-middle white-space-nowrap py-2 text-end">
                <div class="dropdown font-sans-serif position-static">
                  <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal" type="button" id="customer-dropdown-0" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs--1"></span></button>
                  <div class="dropdown-menu dropdown-menu-end border py-0" aria-labelledby="customer-dropdown-0">
                    <div class="bg-white py-2">
                      <a class="dropdown-item text-info" href="{{ route('CreateKeyword',$keyword->id) }}">Edit</a>
                      <a class="dropdown-item text-success" href="{{ route('DeleteKeyword',$keyword->id) }}" onClick="return confirm('Are you sure you want to delete?')">Delete</a>
                      {{-- <a class="dropdown-item text-danger" href="#!">Delete</a> --}}
                    </div>
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="row align-items-center mt-3 mb-3 px-3">
        <div class="pagination d-none"></div>
        <div class="col-auto d-flex">
          <div class="input-group input-group-sm">
            {{-- <span class="input-group-text" id="basic-addon2">entries</span> --}}
          </div>
        </div>
        <div class="col">
          <p class="mb-0 fs--1">
            
        </div>
        <div class="col-auto d-flex ">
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
