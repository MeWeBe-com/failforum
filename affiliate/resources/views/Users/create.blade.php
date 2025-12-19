@extends('layouts.app')
@section('title')
  Add Users
@stop
@section('content')

          <div class="card">
            <div class="card-header">
              <div class="row flex-between-end">
                <div class="col-auto align-self-center">
                  <h5 class="mb-0">Add Users</h5>
                </div>
              </div>
            </div>
            <div class="card-body bg-light">
              <div class="tab-content">
                <div class="tab-pane preview-tab-pane active" role="tabpanel" >
                  <form class="row g-3" method="POST" action="" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input class="form-control" name="id" type="hidden" name="id" value="{{ (!empty($user)) ? $user->id : ""  }}">
                    <div class="col-md-6">
                      <label class="form-label">Name <span class="text-danger fw-700">*</span> </label>
                      <input class="form-control" name="name" type="text" placeholder="Name" value="{{ (!empty($user)) ? $user->name : ""  }}" required>
                      @error('name')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>

                    <div class="col-md-6">
                      <label class="w-100 form-label">Email <span class="text-danger fw-700">*</span>
                      </label>
                      <input class="form-control" name="email" type="email"  value="{{ (!empty($user)) ? $user->email : ""  }}" />
                      @error('email')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>

                    <div class="col-md-6">
                      <label class="w-100 form-label">Password <span class="text-danger fw-700">*</span> 
                      </label>
                      
                      <input class="form-control" name="password" type="password">
                      @error('password')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>
                    
                    <div class="col-md-6">
                      <label class="form-label" >Status</label>
                      <select class="form-select"  name="status" required>
                        <option {{ (!empty($user) && $user->status == "0" ) ? "selected" : ""  }} value="0" selected="selected">Active</option>
                        <option {{ (!empty($user) && $user->status == "1") ? "selected" : ""  }} value="1" >Disable</option>
                      </select>
                      @error('status')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>

                    <div class="col-12 text-end">
                      <button class="btn btn-primary" type="submit" >Save</button>
                    </div>
                  </form>
                </div>
                
              </div>
            </div>
          </div>

          @endsection

          @section('script')
              
          @endsection