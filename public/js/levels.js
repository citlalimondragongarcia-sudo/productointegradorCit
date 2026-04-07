let tableLevels;

$(document).ready(function () 
{
    myTable();
    buttonLevel();
});

function myTable() 
{
    var url = "http://localhost/ci4/admin/read";

    if (!$.fn.DataTable.isDataTable('#myTableLevels')) 
    {
        tableLevels = new DataTable('#myTableLevels', 
        {
            ajax: 
            {
                url: url,
                type: 'GET',
                dataSrc: 'levels'
            },

            responsive: true,
            scrollCollapse: true,
            scrollX: true,
            scrollY: true,
            autoWidth: false,
            deferRender: true,

            columns: 
            [
                { 
                    title: "pk_level", 
                    data: "pk_level", 
                    width: "20%", 
                    className: "text-center" 
                },
                { 
                    title: "level",    
                    data: "level",    
                    width: "50%" 
                },
                { 
                    title: "action",   
                    data: null,       
                    width: "30%", 
                    className: "text-center",
                    orderable: false,
                    render: function (data, type, row) 
                    {
                        return `
                            <button type="button" class="btn btn-warning btn-sm btn-edit" 
                                    data-pk_level="${row.pk_level}" 
                                    data-level="${row.level}">
                                <i class="fa fa-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-delete ms-1" 
                                    data-pk_level="${row.pk_level}">
                                <i class="fa fa-trash"></i>
                            </button>
                        `;
                    }
                }
            ],

            lengthMenu: [
                [3, 5, -1], [3, 5, "Todos"]
            ],

            language: 
            {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            }
        });

        actionTable();
    } 
    else 
    {
        tableLevels.ajax.reload();
    }
}

function actionTable() 
{
    $('#myTableLevels tbody').on('click', '.btn-delete', function () 
    {
        const pk_level = $(this).data('pk_level');
        deleteLevel(pk_level);
    });

    $('#myTableLevels tbody').on('click', '.btn-edit', function () 
    {
        const pk_level = $(this).data('pk_level');
        const level = $(this).data('level');

        $('#pk_level').val(pk_level);
        $('#level').val(level);
        $('#btnLevel').html('<i class="bi bi-pencil-square fs-5"></i> Update level');
    });
}

function buttonLevel()
{
    $('#btnLevel').click(function()
    {
        var pk_level = $('#pk_level').val();
        var level = $('#level').val().trim();
        
        if (level.length !== 0)
        {
            if (pk_level.length !== 0)
            {
                updateLevel(pk_level, level);
            }
            else
            {
                createLevel(level);
            }
        }
    });
}

function createLevel(level)
{
    var url = "http://localhost/ci4/admin/apiCreate";

    $.ajax({
        type: 'POST',
        url: url,
        data: { level: level },

        success: function (response) 
        {
            if (response.status == 200)
            {
                Swal.fire({
                    title: response.message,
                    icon: response.icon,
                    timer: 1500,
                    showConfirmButton: false
                });

                $('#level').val('');
                $('#pk_level').val('');
                $('#btnLevel').html('<i class="bi bi-plus fs-5"></i> Add level');

                tableLevels.ajax.reload();
            }
        },

        error: function (xhr, status, error) 
        {
            console.error("Error en createLevel:", status, error);
        }
    });
}

function updateLevel(pk_level, level)
{
    var url = "http://localhost/ci4/admin/apiUpdate";

    $.ajax({
        type: 'POST',
        url: url,
        data: { 
            pk_level: pk_level,
            level: level 
        },

        success: function (response) 
        {
            if (response.status == 200)
            {
                Swal.fire({
                    title: response.message,
                    icon: response.icon,
                    timer: 1500,
                    showConfirmButton: false
                });

                $('#level').val('');
                $('#pk_level').val('');
                $('#btnLevel').html('<i class="bi bi-plus fs-5"></i> Add level');

                tableLevels.ajax.reload();
            }
        },

        error: function (xhr, status, error) 
        {
            console.error("Error en updateLevel:", status, error);
        }
    });
}

function deleteLevel(pk_level)
{
    var url = "http://localhost/ci4/admin/apiDelete";

    $.ajax({
        type: 'POST',
        url: url,
        data: { pk_level: pk_level },

        success: function (response) 
        {
            if (response.status == 200)
            {
                Swal.fire({
                    title: response.message,
                    icon: response.icon,
                    timer: 1500,
                    showConfirmButton: false
                });

                $('#level').val('');
                $('#pk_level').val('');
                $('#btnLevel').html('<i class="bi bi-plus fs-5"></i> Add level');

                tableLevels.ajax.reload();
            }
        },

        error: function (xhr, status, error) 
        {
            console.error("Error en deleteLevel:", status, error);
        }
    });
}