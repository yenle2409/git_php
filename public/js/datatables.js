(function() {
    "use strict";

    window.makeDataTable = function(tableId, options, formId) {
        let defaultOptions = {
            serverSide: true,
            processing: true,
            responsive: true,
            searching: false,
            info: false,
            lengthChange: true,
            lengthMenu: [[30, 50, 100], [30, 50, 100]],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                data: function (data) {
                    if (typeof formId !== 'undefined') {
                        let formData = $(formId).serializeArray();
                        $.each(formData, function(i, item) {
                            data[item['name']] = item['value'];
                        });
                    }
                }
            },
            oLanguage: {
                sLengthMenu: "_MENU_",
                sSearch: "",
                sEmptyTable:     "Không có dữ liệu hiển thị.",
                sInfo:           "全 _TOTAL_ 件中 _START_ 件 ～ _END_ 件を表示",
                sInfoEmpty:      " 0 件中 0 から 0 まで表示",
                sInfoFiltered:   "（全 _MAX_ 件より抽出）",
                sInfoPostFix:    "",
                sInfoThousands:  ",",
                sLengthMenu:     "Số dòng hiển thị ：_MENU_",
                sLoadingRecords: "Đang tải ...",
                sProcessing:     "Đang tải ...",
                sSearch:         "検索:",
                sZeroRecords:    "Không có dữ liệu hiển thị.",
                oPaginate: {
                    sFirst:    "Đầu",
                    sLast:     "Cuối",
                    sNext:     "Trang tiếp",
                    sPrevious: "Trang trước"
                },
                oAria: {
                    sSortAscending:  ": 列を昇順に並べ替えるにはアクティブにする",
                    sSortDescending: ": 列を降順に並べ替えるにはアクティブにする"
                }
            },
            columns: [],
            order: [
                [0, "desc"]
            ],
            bInfo: false,
            pageLength: 30,
            buttons: []
        }

        let tableOptions;

        if (typeof options !== 'undefined') {
            tableOptions = Object.assign(defaultOptions, options);
        } else {
            tableOptions = defaultOptions;
        }

        return $(tableId).DataTable(tableOptions);
    }
})();
