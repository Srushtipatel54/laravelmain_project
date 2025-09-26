@extends('admin.layouts.app')

@section('content')
    <div id="main-wrapper">
        <div class="page-wrapper">

            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor m-b-0 m-t-0">Products</h3>
                    </div>
                </div>
                @include('flash::message')
                <div class="row">
                    <div class="col-12">
                        <!-- Column -->
                        <div class="card-body" style="margin: 0px;padding: 0px;">
                            <table class="tablesaw table-bordered table-hover table" data-tablesaw-mode="swipe"
                                   data-tablesaw-sortable data-tablesaw-sortable-switch data-tablesaw-minimap
                                   data-tablesaw-mode-switch>
                                <thead>
                                <tr>
            
                                    
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Product Name
                                    </th>
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3">Description
                                    </th>
                                    
                                   
                                    
                                    
                                    <th scope="col" data-tablesaw-sortable-col data-tablesaw-sortable-default-col
                                        data-tablesaw-priority="3" colspan="2">Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                
                                    @foreach ($product as $products)
                                        <tr>
                                            
                                            <td>{{ $products->productname }}</td>
                                            <td>{{ $products->description }}</td>
                                            <td>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal"
                                style="float: right;margin-right: 181px;"><a href="{{URL('/admin/products/destroy/'. $products->id)}}">Delete</a>
                        </button>
                        <button type="button" class="btn btn-warning" data-dismiss="modal"
                                style="float: right;margin-right: 181px;"><a href="{{URL('/admin/products/edit/'. $products->id)}}">Edit</a>
                                </a></button>
                    
                    </td>	
                                    @endforeach
                               
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    
@endsection

 