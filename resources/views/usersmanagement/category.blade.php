@extends('layouts.app')
@section('template_title')
Category 
@endsection
@section('content')

<!-- Start Page Content -->
<!-- ============================================================== -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Add Category</h4>
                                @if(Session::has('flash_msg'))
                                <div class="{{Session::get('class')}}">
                                {{Session::get('flash_msg')}}
                                </div>
                                @endif
                                {{Form::open(['url'=>route('store_user_category')])}}
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" id="category_name" name="name" class="form-control" placeholder="Subject*" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" id="slug" name="slug" class="form-control" placeholder="Slug" readonly>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-info">Submit</button>
                                            <button type="reset" class="btn btn-dark">Reset</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                         <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Category List</h4>
                                <table class="table" id="datatable">
                                <thead>
                                <tr>
                                <th> Category Name</th>
                                <th> Action </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($category as $cat)
                                <tr>
                                <td>{{$cat->name}}</td>
                                <td><form method="POST" action="{{ route('delete_user_category', $cat->id) }}" style="display:inline" onsubmit="return confirm('Are you sure?');">@csrf @method('DELETE')<button type="submit" class="btn btn-link p-0" title="Delete"><i class="fa fa-trash"></i></button></form></td>
                                </tr>
                                @endforeach
                                </tbody>
                                </table>
                            </div>
                         </div>
                    </div>
                </div>
@include('scripts.forms-script')
<!-- ============================================================== -->
<!-- End PAge Content -->
<!-- ============================================================== -->
<!-- ============================================================== -->
@endsection

@section('footer_scripts')
<script>
    $(document).ready(function(){
        $("#datatable").DataTable();
    })
    </script>
@endsection
