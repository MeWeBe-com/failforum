@extends('layouts.app')
@section('title')
  Articles
@stop
@section('content')

          <div class="card">
            <div class="card-header">
              <div class="row flex-between-end">
                <div class="col-auto align-self-center">
                  <h5 class="mb-0">Add Articles</h5>
                </div>
              </div>
            </div>
            <div class="card-body bg-light">
              <div class="tab-content">
                <div class="tab-pane preview-tab-pane active" role="tabpanel" >
                  <form class="row g-3" method="POST" action="{{ route('StoreArticle') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input class="form-control" name="id" type="hidden" name="id" value="{{ (!empty($articles)) ? $articles->article_id : ""  }}">
                    <div class="col-md-12">
                      <label class="form-label">Name <span class="text-danger fw-700">*</span> </label>
                      <input class="form-control" name="title" type="text" placeholder="Name" value="{{ (!empty($articles)) ? $articles->title : ""  }}" required>
                      @error('name')
                        <strong>{{ $message }}</strong>
                      @enderror
                    </div>

                    <div class="col-md-12">
                      <label class="form-label">Short Description <span class="text-danger fw-700">*</span> </label>
                      <div class="min-vh-50">
                        <textarea class="tinymce d-none" name="short_description">{{ (!empty($articles)) ? $articles->short_description : ""  }}</textarea>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <label class="form-label">Description <span class="text-danger fw-700">*</span> </label>
                      <div class="min-vh-50">
                        <textarea class="tinymce d-none" name="description">{{ (!empty($articles)) ? $articles->description : ""  }}</textarea>
                      </div>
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