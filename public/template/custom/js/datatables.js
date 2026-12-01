// default config
$('.datatables-search-form').val('');

// pencarian per kolom
var defaultDataTableConfigSS = {
    searchDelay: 2000, // delay 1000ms
    processing: true,
    serverSide: true,
    ordering: false,
    // scrollX: true,
    stateSave: true,
    stateSaveParams: function (settings, data) {
        // hanya simpan halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    stateLoadParams: function (settings, data) {
        // load hanya halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    lengthMenu: [
        [5, 10, 20],
        [5, 10, 20]
    ],
    dom: 'rt<"row mt-2"<"col-sm-6"l><"col-sm-6 text-end"p>>',
    language: {
        processing: "<div class='custom-processing-main'><i class='fas fa-spinner fa-pulse'></i> Loading... </div>",
        paginate: {
            previous: "&laquo;", // « atau <<
            next: "&raquo;"     // » atau >>
        },
        zeroRecords: "Data Empty",
        infoEmpty: "Data Empty",
        lengthMenu: "<i class='fas fa-list datatables-show-lenght'></i> _MENU_",
    },
    initComplete: function(settings, json) {
        let api = this.api();

        // Event saat processing (loading spinner)
        api.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $('.custom-processing').show();
                $('#table-data_paginate').hide();
            } else {
                $('.custom-processing').hide();
                $('#table-data_paginate').show();
            }
        });

        // Tambah row spinner di bawah filter
        let spinnerRow = $('<tr class="datatable-spinner-row"><td colspan="' + api.columns().count() + '" class="text-center"><i class="fas fa-spinner fa-pulse text-primary"></i> Memproses data...</td></tr>');
        spinnerRow.hide();
        $(api.table().header()).find("tr:last").after(spinnerRow); // pasang setelah baris filter

        // Event saat processing
        api.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                spinnerRow.show();
            } else {
                spinnerRow.hide();
            }
        });

        // Pencarian per kolom (pastikan ada <input> di thead)
        api.columns().every(function () {
            var that = this;

            $('input, select', this.header()).on('keyup change', function () {
                if (that.search() !== this.value) {
                    that.search(this.value).draw();
                }
            });
        });

        let processingBottom = $('<div class="custom-processing"><i class="fas fa-spinner fa-pulse"></i> Loading... &nbsp;&nbsp;&nbsp;</div>');
        processingBottom.insertAfter('.dataTables_paginate');
        processingBottom.hide();
    }
};

// pencarian global dan bisa ordering
var defaultDataTableConfigSS2 = {
    searchDelay: 2000, // delay 1000ms
    processing: true,
    serverSide: true,
    ordering: true,
    // scrollX: true,
    stateSave: true,
    stateSaveParams: function (settings, data) {
        // hanya simpan halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    stateLoadParams: function (settings, data) {
        // load hanya halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    lengthMenu: [
        [5, 10, 20],
        [5, 10, 20]
    ],
    language: {
        processing: "<div class='custom-processing-main'><i class='fas fa-spinner fa-pulse'></i> Loading... </div>",
        paginate: {
            previous: "&laquo;", // « atau <<
            next: "&raquo;"     // » atau >>
        },
        zeroRecords: "Data Empty",
        infoEmpty: "Data Empty",
        lengthMenu: "<i class='fas fa-list datatables-show-lenght'></i> _MENU_",
    },
    initComplete: function(settings, json) {
        let api = this.api();

        // Event saat processing (loading spinner)
        api.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $('.custom-processing').show();
                $('#table-data_paginate').hide();
            } else {
                $('.custom-processing').hide();
                $('#table-data_paginate').show();
            }
        });

        // Tambah row spinner di bawah filter
        let spinnerRow = $('<tr class="datatable-spinner-row"><td colspan="' + api.columns().count() + '" class="text-center"><i class="fas fa-spinner fa-pulse text-primary"></i> Mencari data...</td></tr>');
        spinnerRow.hide();
        $(api.table().header()).find("tr:last").after(spinnerRow); // pasang setelah baris filter

        // Event saat processing
        api.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                spinnerRow.show();
            } else {
                spinnerRow.hide();
            }
        });

        let processingBottom = $('<div class="custom-processing"><i class="fas fa-spinner fa-pulse"></i> Loading... &nbsp;&nbsp;&nbsp;</div>');
        processingBottom.insertAfter('.dataTables_paginate');
        processingBottom.hide();
    }
};

var defaultDataTableConfigCS = {
    processing: true,
    ordering: false,
    stateSave: true,
    // scrollX: true,
    stateSaveParams: function (settings, data) {
        // hanya simpan halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    stateLoadParams: function (settings, data) {
        // load hanya halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    lengthMenu: [
        [5, 10, 25, 50, 100, 500],
        [5, 10, 25, 50, 100, 500]
    ],
    dom: 'rt<"row mt-2"<"col-sm-6"l><"col-sm-6 text-end"p>>',
    language: {
        processing: "<div class='custom-processing-main'><i class='fas fa-spinner fa-pulse'></i> Loading... </div>",
        paginate: {
            previous: "&laquo;", // « atau <<
            next: "&raquo;"     // » atau >>
        },
        zeroRecords: "Data Empty",
        infoEmpty: "Data Empty",
        lengthMenu: "<i class='fas fa-list datatables-show-lenght'></i> _MENU_",
    },
    initComplete: function(settings, json) {
        let api = this.api();

        // Pencarian per kolom (pastikan ada <input> di thead)
        api.columns().every(function () {
            var that = this;

            $('input', this.header()).on('keyup change', function () {
                if (that.search() !== this.value) {
                    that.search(this.value).draw();
                }
            });

            $('select', this.header()).on('change', function () {
                let colIndex = $(this).parent().index(); // ambil index kolom
                let val = this.value;

                if (val) {
                    // ^ dan $ supaya match persis
                    $('#table-data').DataTable().column(colIndex).search('^' + val + '$', true, false).draw();
                } else {
                    $('#table-data').DataTable().column(colIndex).search('').draw();
                }
            });
        });
    }
};

var defaultDataTableConfigCS2 = {
    processing: true,
    ordering: true,
    stateSave: true,
    // scrollX: true,
    stateSaveParams: function (settings, data) {
        // hanya simpan halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    stateLoadParams: function (settings, data) {
        // load hanya halaman
        data.search = {};
        data.columns.forEach(c => c.search = {});
        data.order = [];
        data.columns.forEach(function(col) {
            delete col.visible;
        });
    },
    lengthMenu: [
        [5, 10, 25, 50, 100, 500],
        [5, 10, 25, 50, 100, 500]
    ],
    language: {
        processing: "<div class='custom-processing-main'><i class='fas fa-spinner fa-pulse'></i> Loading... </div>",
        paginate: {
            previous: "&laquo;", // « atau <<
            next: "&raquo;"     // » atau >>
        },
        zeroRecords: "Data Empty",
        infoEmpty: "Data Empty",
        lengthMenu: "<i class='fas fa-list datatables-show-lenght'></i> _MENU_",
    },
    initComplete: function(settings, json) {
        let api = this.api();

        // Pencarian per kolom (pastikan ada <input> di thead)
        api.columns().every(function () {
            var that = this;

            $('input', this.header()).on('keyup change', function () {
                if (that.search() !== this.value) {
                    that.search(this.value).draw();
                }
            });

            $('select', this.header()).on('change', function () {
                let colIndex = $(this).parent().index(); // ambil index kolom
                let val = this.value;

                if (val) {
                    // ^ dan $ supaya match persis
                    $('#table-data').DataTable().column(colIndex).search('^' + val + '$', true, false).draw();
                } else {
                    $('#table-data').DataTable().column(colIndex).search('').draw();
                }
            });
        });
    }
};
