@extends('layouts.app')
@section('title')
  Add Keyword
@stop
@section('content')

          <div class="card">
            <div class="card-header">
              <div class="row flex-between-end">
                <div class="col-auto align-self-center">
                  <h5 class="mb-0">Add Keyword</h5>
                </div>
              </div>
            </div>
            <div class="card-body bg-light">
              <div class="tab-content">
                <div class="tab-pane preview-tab-pane active" role="tabpanel" >
                  <form class="row g-3" method="POST" action="{{ route('StoreKeyword') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input class="form-control" name="id" type="hidden" name="id" value="{{ (!empty($keywords)) ? $keywords->id : ""  }}">
                    <div class="col-md-6">
                      <label class="form-label">Name <span class="text-danger fw-700">*</span> </label>
                      <input class="form-control" name="keywords" type="text" placeholder="Name" value="{{ (!empty($keywords)) ? $keywords->keywords : ""  }}" required>
                      @error('name')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Link <span class="text-danger fw-700">*</span> </label>
                      <input class="form-control" name="link" type="text" placeholder="Affiliate Product Link" value="{{ (!empty($keywords)) ? $keywords->link : ""  }}">
                      @error('name')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>
                    
                    <div class="col-md-6">
                      <label class="form-label" >Type</label>
                      <select class="form-select"  name="type" required>
                        <option {{ (!empty($keywords) && $keywords->type == "article" ) ? "selected" : ""  }} value="article" selected="selected">Article</option>
                        <option {{ (!empty($keywords) && $keywords->type == "affiliate") ? "selected" : ""  }} value="affiliate" >Affiliate</option>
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