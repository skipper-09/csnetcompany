@extends('backend.layout.app')

@section('title', $page_name)

@push('css')
@endpush
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4 ">
            <div class="d-flex align-items-center align-content-center justify-content-between px-4 pt-3 pb-1">
                <h4 class="fw-bold">{{ $page_name }}</h4>

                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">{{ $page_name }}</li>
                </ol>


            </div>
        </div>
        <!-- Striped Rows -->
        <div class="card px-4 py-4">
            @can('create-knowledgebase')
                <div class="mb-4">
                    <a href="{{ route('backend.add.knowledgebase') }}" class="btn btn-sm btn-primary">Tambah
                        {{ $page_name }}</a>
                </div>
            @endcan
            <div class="table-responsive text-nowrap">
                <table class=" table table-striped " id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Category</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Keywords</th>
                            <th>Content</th>
                            <th>Priority</th>
                            <th>Is Active</th>
                            @canany(['update-knowledgebase', 'delete-knowledgebase'])
                                <th>Actions</th>
                            @endcanany
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
        <!--/ Striped Rows -->
    </div>
@endsection


@push('js')
    <script>
        $(document).ready(function() {

            $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('backend.knowledgebase.getData') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'category',
                        name: 'category'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'slug',
                        name: 'slug'
                    },
                    {
                        data: 'keywords',
                        name: 'keywords'
                    },
                    {
                        data: 'content',
                        name: 'content'
                    },
                    {
                        data: 'priority',
                        name: 'priority'
                    },
                    {
                        data: 'is_active',
                        name: 'is_active'
                    },
                    @canany(['update-knowledgebase', 'delete-knowledgebase'])
                        {
                            data: 'action',
                            name: 'action'
                        }
                    @endcanany

                ]
            });

        });
    </script>
@endpush
