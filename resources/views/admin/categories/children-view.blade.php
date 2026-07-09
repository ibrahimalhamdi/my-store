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
                            data-bs-target="#addCategoryModal">إضافة قسم</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive table-desi">
                            <table class="table all-package table-category" id="editableTable">
                                <thead>
                                    <tr>
                                        <th>م</th>
                                        <th>الاسم</th>
                                        <th>القسم الرئيسي</th> <!-- جديد -->
                                        <th>الوصف</th>
                                        <th>الحالة</th>
                                        <th>الصورة</th>
                                        <th>خيارات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subCategories as $key => $subcategory)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $subcategory->name }}</td>
                                            <td>{{ $subcategory->parent ? $subcategory->parent->name : '-' }}</td>
                                            <!-- القسم الرئيسي -->
                                            <td>{{ $subcategory->description ?? '-' }}</td>
                                            <td>
                                                @if($subcategory->is_active)
                                                    <span class="badge bg-success">مفعل</span>
                                                @else
                                                    <span class="badge bg-danger">غير مفعل</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($subcategory->image)
                                                    <img src="{{ asset('storage/' . $subcategory->image) }}"
                                                        alt="{{ $subcategory->name }}" width="60">
                                                @else
                                                    <span>-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <!-- تعديل -->
                                                <a href="#editCategoryModal-{{ $subcategory->id }}" data-bs-toggle="modal">
                                                    <i class="fa fa-edit text-primary" title="Edit"></i>
                                                </a>

                                                <!-- حذف -->
                                                <a href="#deleteCategoryModal-{{ $subcategory->id }}" data-bs-toggle="modal">
                                                    <i class="fa fa-trash text-danger" title="Delete"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        @include('admin.categories.partials.edit-category', ['category' => $subcategory])
                                        @include('admin.categories.partials.delete-category', ['category' => $subcategory])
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
    @include('admin.categories.partials.add-category')


    {{-- <div class="bottom-space"></div> --}}
@endsection