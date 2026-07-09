@extends('layouts.admin')

@section('content')

    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-lg-6">
                    <div class="page-header-left">
                        <h3>Category
                            <small>Multikart Admin panel</small>
                        </h3>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ol class="breadcrumb pull-right">
                        <li class="breadcrumb-item">
                            <a href="index.html">
                                <i data-feather="home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Digital</li>
                        <li class="breadcrumb-item active">Category</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->

    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <form class="form-inline search-form search-box">
                            <div class="form-group">
                                <input class="form-control-plaintext" type="search" placeholder="Search..">
                            </div>
                        </form>

                        <button type="button" class="btn btn-primary mt-md-0 mt-2" data-bs-toggle="modal"
                            data-bs-target="#addbrandModal">إضافة براند</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive table-desi">
                            <table class="table all-package table-category" id="editableTable">
                                <thead>
                                    <tr>
                                        <th>م</th>
                                        <th>الاسم</th>
                                        <th> الصوره</th>
                                        <th> العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($brands as $key => $brand)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $brand->name }}</td>
                                            <td>
                                                @if($brand->logo)
                                                    <img src="{{ asset('storage/' . $brand->logo) }}"
                                                        alt="{{ $brand->name }}" width="60">
                                                @else
                                                    <span>-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- تعديل -->
                                                <a href="#editbrandModal-{{ $brand->id }}" data-bs-toggle="modal">
                                                    <i class="fa fa-edit text-primary" title="Edit"></i>
                                                </a>

                                                <!-- حذف -->
                                                <a href="#deletebrandModal-{{ $brand->id }}" data-bs-toggle="modal">
                                                    <i class="fa fa-trash text-danger" title="Delete"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        @include('admin.brands.partials.edit-brand', ['Brand' => $brand])
                                        @include('admin.brands.partials.delete-brand', ['brand' => $brand])
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->

    <!-- مودال إضافة قسم -->
    @include('admin.brands.partials.add-brand')


    {{-- <div class="bottom-space"></div> --}}
@endsection
