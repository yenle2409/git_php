@extends('Layout_admin')
@section('title')
    Blog
@endsection
@section('content')

    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Product</h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                <i class="fa fa-wrench"></i>
                            </a>
            
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <div class="ibox-content">

                        <div class="panel blank-panel">
                            <div class="panel-heading">
                                <div class="panel-options">
                                    <ul class="nav nav-tabs">
                                        <li id="li_tab1"><a class="nav-link active" href="#tab-1" data-toggle="tab">Danh sách Blog</a></li>
                                        <li id="li_tab2"><a class="nav-link" href="#tab-2" data-toggle="tab">Thêm Blog</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
                                    {{-- Tab 1 --}}
                                    <div class="tab-pane active" id="tab-1">
                                        <div class="table-responsive">
                                            <table id="data_load" style="width: 100%;"
                                                class="table table-striped table-bordered table-hover dataTables-example">
                                                <thead>
                                                    <tr style="text-transform: capitalize;">
                                                        <th><input type="checkbox" id="checkAll"></th>
                                                        <th>Tiêu đề</th>
                                                        <th>Slug</th>
                                                        <th>Hình ảnh</th>
                                                        <th>Trạng thái</th>
                                                        <th>Hành động</th>
                                                    </tr>
                                                </thead>

                                                <tfoot>
                                                    <tr style="text-transform: capitalize;">
                                                        <th>
                                                            <input type="checkbox" id="checkAll_footer" style = "display:none;">
                                                            <button
                                                                id="deleteAllcheck" class="ladda-button btn btn-danger none"
                                                                data-style="expand-right">Xóa
                                                            </button>
                                                        </th>
                                                        <th>Tiêu đề</th>
                                                        <th>Slug</th>
                                                        <th>Hình ảnh</th>
                                                        <th>Trạng thái</th>
                                                        <th>Hành động</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    {{-- Tab 2 --}}
                                    <div class="tab-pane" id="tab-2">
                                        <form method="post"
                                            enctype="multipart/form-data" role="form" id="formsample">
                                            <input type="hidden" name="id" id="id">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="ibox" id="ibox2" style="margin-top: 5%;">
                                                        <div
                                                            class="form-group row {{ $errors->has('title') ? 'has-error' : '' }}">
                                                            <label class="col-sm-2 col-form-label">Tiêu đề <sup
                                                                    class="text-danger">*</sup></label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control"
                                                                    name="title" id="title"
                                                                    onkeyup="ChangeToSlugBlog();"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        
                                                        <div
                                                            class="form-group row {{ $errors->has('slug') ? 'has-error' : '' }}">
                                                            <label class="col-sm-2 col-form-label">Slug <sup
                                                                    class="text-danger">*</sup></label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control"
                                                                    name="slug" id="slug"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="form-group row {{ $errors->has('description') ? 'has-error' : '' }}">
                                                            <label class="col-sm-2 col-form-label">Mô tả <sup
                                                                    class="text-danger">*</sup></label>
                                                            <div class="col-sm-10">
                                                                <input type="text" class="form-control"
                                                                    name="description" id="description"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row"><label
                                                                class="col-sm-2 col-form-label">Image</label>
                                                            <div class="col-sm-10">
                                                                <input type="file" class="form-control file_image"
                                                                    name="image" accept="image/*" multiple=""
                                                                    id="image">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group row"><label
                                                                class="col-sm-2 col-form-label">Status<sup
                                                                    class="text-danger">*</sup></label>
                                                            <div class="col-sm-10">
                                                                <select class="form-control" name="status" id="status">
                                                                    <option value="">--- Chọn ---</option>
                                                                    <option value="1">Hiển thị</option>
                                                                     <option value="0">Ẩn</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="ibox ">
                                                        <div
                                                            class="form-group {{ $errors->has('content') ? 'has-error' : '' }}">
                                                            <label class="font-normal">Nội dung  <sup
                                                                    class="text-danger">*</sup></label>
                                                            <textarea rows="5" name="content" id="content" required=""></textarea>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hr-line-dashed"></div>
                                            <div class="form-group row">
                                                <div class="col-sm-12 col-sm-offset-2">
                                                    <input type="hidden" name="action" id="action" value="Add">
                                                    <button class="btn btn-primary btn-lg ladda-button float-right"
                                                        data-style="expand-right" type="submit">Save
                                                        changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete --}}
    <div class="modal inmodal" id="Modal_delete" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content animated flipInY">
                <div class="modal-header">
                    <button style="margin-top: -10%; margin-right: -5%;" type="button" class="close"
                        data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                        class="sr-only">Đóng</span></button>
                     <h4 class="modal-title">Xóa</h4>

                </div>
                <input type="hidden" name="hidden_id_blog" id="hidden_id_blog">
                <div class="modal-body">
                    <p>Bạn có muốn xóa Blog?</p>
                </div>
                <form method="POST" id="delete_blog">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-dismiss="modal">Không</button>
                        <button type="submit" class="ladda-button btn btn-danger" data-style="expand-right">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{ asset('backend/js/simple.money.format.js') }}"></script>
    <script src="{{ asset('backend/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('backend/ckeditor/ckfinder/ckfinder.js') }}"></script>
    <script type="text/javascript">
        function CKupdate(){
            for(instance in CKEDITOR.instance){
                CKEDITOR.instances['content'].updateElement();
            }
        }
        $('.money').simpleMoneyFormat();

        $(document).ready(function() {
            CKEDITOR.config.autoParagraph = false;
            CKEDITOR.replace('content');
            // Load data
            $('#data_load').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                pageLength: 10,
                responsive: true,
                order: [],
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [{
                        extend: 'copy'
                    },
                    {
                        extend: 'csv'
                    },
                    {
                        extend: 'excel',
                        title: 'productFile'
                    },
                    {
                        extend: 'pdf',
                        title: 'productFile'
                    },

                    {
                        extend: 'print',
                        customize: function(win) {
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ],
                ajax: {
                    url: "{{ route('blog.index') }}",
                },
                columns: [{
                        data: null,
                        className: 'tdcheckbox',
                        render: function(data, type, full, meta) {
                            return '<input type="checkbox" name="ids" id="ids" class="checkboxclass" value="' +
                                data.id + '">';
                        },
                        orderable: false
                    },
                    {
                        data: 'title'
                    },
                    {
                        data: 'slug'
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            return "<img src=/uploads/blog/" + data.image +
                                " width='80px' height='80px' class='img-thumbnail' />";
                        },
                        orderable: false
                    },
                    {
                        data: null,
                        render: function(data, type, full, meta) {
                            if (data.status == 1) {
                                return '<div class="switch">\
                                                <div class="onoffswitch">\
                                                    <input type="checkbox" checked class="onoffswitch-checkbox click" id="example' +
                                    data.id + '" value="' + data.id + '">\
                                                    <label class="onoffswitch-label" for="example' + data.id + '">\
                                                        <span class="onoffswitch-inner"></span>\
                                                        <span class="onoffswitch-switch"></span>\
                                                    </label>\
                                                </div>\
                                            </div>'
                            } else {
                                return '<div class="switch">\
                                                <div class="onoffswitch">\
                                                    <input type="checkbox" class="onoffswitch-checkbox click" id="example' +
                                    data
                                    .id + '" value="' + data.id + '">\
                                                    <label class="onoffswitch-label" for="example' + data.id + '">\
                                                        <span class="onoffswitch-inner"></span>\
                                                        <span class="onoffswitch-switch"></span>\
                                                    </label>\
                                                </div>\
                                            </div>'
                            }
                        },
                    },
                    {
                        data: 'action',
                        orderable: false
                    },
                ]

            });
            // Status
            $(document).on('click', '.click', function(e) {
                e.preventDefault();
                var checked = $(this).is(':checked');
                var id = $(this).val();
                var action = 'blog';
                var statusss = '';

                if (checked == true) {
                    statusss = 1;
                } else {
                    statusss = 0;
                }
                $.ajax({
                    type: 'post',
                    url: '{{ route('status.store') }}',
                    data: {
                        statusss: statusss,
                        id: id,
                        action: action
                    },
                    success: function(response) {
                        toastr.success(response.message, 'Notification');
                        $('#data_load').DataTable().ajax.reload();
                    }
                });
            });
            // Show Delete
            $(document).on('click', '.delete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                $('#Modal_delete').modal('show');

                $.ajax({
                    type: "get",
                    url: "blog/" + id + "/edit",
                    dataType: "json",
                    success: function(response) {
                        if (response.status == 404) {
                            toastr.error(response.message, 'Notification');
                        } else {
                            $('#hidden_id_blog').val(response.blog.id);
                            $('#body_blog').html('');
                            $('#body_blog').append('' + response.blog.title + '');
                        }
                    }
                });
            });
            // Delete
            $(document).on('submit', '#delete_blog', function(e) {
                e.preventDefault();
                var id = $('#hidden_id_blog').val();
                let Editform = new FormData($('#delete_blog')[0]);
                $.ajax({
                    type: "delete",
                    url: "blog/" + id,
                    data: Editform,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.status == 404) {
                            toastr.error(response.message, 'Notification');
                        } else {
                            $('#data_load').DataTable().ajax.reload();
                            setTimeout(function() {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    timeOut: 4000
                                };
                                toastr.success(response.message, 'Notification');
                                $('#Modal_delete').modal('hide');
                            }, 2000);
                        }
                    }
                });
            });
            // Delete All
            $(document).on('click', '#deleteAllcheck', function(e) {
                e.preventDefault();
                var allids = [];
                var action = 'blog';
                $('input:checkbox[name=ids]:checked').each(function() {
                    allids.push($(this).val());
                });

                $.ajax({
                    type: 'post',
                    url: '{{ route('remove.store') }}',
                    data: {
                        allids: allids,
                        action: action
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $('#data_load').DataTable().ajax.reload();
                            $('#deleteAllcheck').addClass('none');
                            setTimeout(function() {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    timeOut: 4000
                                };
                                toastr.success(response.message, 'Notification');
                            }, 2000);
                        } else {
                            setTimeout(function() {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    timeOut: 4000
                                };
                                toastr.error(response.message, 'Notification');
                            }, 2000);
                            $('#deleteAllcheck').addClass('none');
                        }
                    }
                });
            });
            // Click Tab 1
            $(document).on('click','#li_tab1 a,#li_tab2 a',function(e){
                e.preventDefault();
                $('#formsample')[0].reset();
                $('#li_tab2 a').text('Add Blog');
                $('#action').val('Add');
                if($('#action').val() == 'Add')
                {
                    CKupdate();
                    $('#content').text('');
                    CKEDITOR.instances['content'].setData(content);
                }
            });
            // Edit
            $(document).on('click','.editBlog',function(e){
                e.preventDefault();
                var id = $(this).data('id');
                $('#tab-1').removeClass('active');
                $('#li_tab1 a').removeClass('active');
                $('#tab-2').addClass('active show');
                $('#li_tab2 a').addClass('active');

                $.ajax({
                    type: 'get',
                    url: 'blog/'+id+'/edit',
                    dataType: 'json',
                    success:function(response){
                        $('#id').val(id);
                        $('#action').val('Edit');
                        $('#li_tab2 a').text('Edit "'+response.blog.title+'"');
                        $('#slug').val(response.blog.slug);
                        $('#status').val(response.blog.status);
                        $('#title').val(response.blog.title);
                        $('#description').val(response.blog.description);
                        CKupdate();
                        $('#content').text(response.blog.content);
                        CKEDITOR.instances['content'].setData(content);
                    }
                });

            });
            // Add & Update Product
            $(document).on('submit','#formsample',function(e){
                e.preventDefault();
                var id = $('#id').val();
                var action_url = '';

                var image = $('#image')[0].files[0];
                var title = $('#title').val();
                var slug = $('#slug').val();
                var status = $('#status').val();
                var description = $('#description').val();
                var content = $('#content').val();

                var data = new FormData(this);
                data.append('image', image);
                data.append('title', title);
                data.append('slug', slug);
                data.append('status', status);
                data.append('description', description);
                data.append('content', content);
  
                if($('#action').val() == 'Add')
                {
                    action_url = "{{ route('blog.store') }}";
                    data.append('_method', 'POST');
                }

                if($('#action').val() == 'Edit')
                {
                    action_url = "blog/"+id;
                    data.append('_method', 'PUT');
                }

                $.ajax({
                    type: 'post',
                    url: action_url,
                    data: data,
                    contentType: false,
                    cache: false,
                    processData: false,
                    dataType:"json",
                    success:function(response){
                        if (response.status == 400) {
                            $.each(response.errors, function(key, err_values){
                                toastr.error(err_values,'Notification');
                            });
                        }else if(response.status == 404){
                            setTimeout(function() {
                                toastr.options = {
                                closeButton: true,
                                progressBar: true,
                                showMethod: 'slideDown',
                                timeOut: 4000
                                };
                                toastr.error(response.message,'Notification');
                            }, 2000);
                        }else{
                            $('#formsample')[0].reset();
                            if($('#action').val() == 'Add'){
                                CKupdate();
                                $('#content').text('');
                                CKEDITOR.instances['content'].setData(content);
                            }else{
                                CKupdate();
                                $('#content').text('');
                                CKEDITOR.instances['content'].setData(content);
                                $('#formsample')[0].reset();
                                $('#li_tab2 a').text('Add Product');

                                setTimeout(function() {
                                    $('#li_tab2 a').removeClass('active show');
                                    $('#li_tab1 a').addClass('active show');
                                    $('#tab-2').removeClass('active');
                                    $('#tab-1').addClass('active');
                                }, 2000);
                            }
                            $('#action').val('Add');
                            $('#data_load').DataTable().ajax.reload();
                            setTimeout(function() {
                                toastr.options = {
                                closeButton: true,
                                progressBar: true,
                                showMethod: 'slideDown',
                                timeOut: 4000
                                };
                                toastr.success(response.message,'Notification');
                            }, 2000);
                        }
                    }
                });
            });
        });
    </script>
@endsection
