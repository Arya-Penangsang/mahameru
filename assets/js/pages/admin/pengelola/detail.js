$(function() {
    const adminID = window.location.pathname.split('/')[4];
    
    const load = () => {
        axios.get(`/api/dashboard/admin/${adminID}`)
            .then(res => {
                $('#admin-nama-breadcrumb').text(res.data.data.name ? res.data.data.name : '')
                $('#admin-status').html(res.data.data.active == "1" ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>')
                $('#admin-nama-title').text(res.data.data.name ? res.data.data.name : '')
                $('#admin-email').text(res.data.data.email ? res.data.data.email : '')
                $('#admin-arsip-count').text(res.data.data.arsip_count ? res.data.data.arsip_count+' arsip' : '0 arsip')
                $('#admin-last-login').text(res.data.data.last_login ? res.data.data.last_login : '')

                if(res.data.data.active == "1") {
                    $('#nonaktif-menu-btn').show();
                } else {
                    $('#aktif-menu-btn').show();
                }

                $('#admin-otoritas').html('');
                res.data.data.roles.forEach(role => {
                    // parse background {bg}
                    switch (role.group_id) {
                        case '1':
                            $('#otoritas-pengelola').attr('checked', true);
                            bg = 'danger';
                            break;
                        case '2':
                            $('#otoritas-arsip-publik').attr('checked', false);
                            $('#otoritas-arsip-rahasia').attr('checked', true);
                            bg = 'warning text-dark';
                            break;
                        case '3':
                            $('#otoritas-arsip-publik').attr('checked', true);
                            $('#otoritas-arsip-rahasia').attr('checked', false);
                            bg = 'success';
                            break;
                        case '4':
                            $('#otoritas-aduan').attr('checked', true);
                            bg = 'info';
                            break;
                        case '5':
                            $('#otoritas-klasifikasi').attr('checked', true);
                            bg = 'dark text-light';
                            break;
                    
                        default:
                            bg = 'dark text-light'
                            break;
                    }
                    $('#admin-otoritas').append(`<span class="badge bg-${bg} m-1">${role.description}</span>`)
                })
            })
            .finally(() => {
            })
    }

    load();

    $('#ubah-otoritas-menu-btn').on('click', function() {
        $('#ubahOtoritasModal').modal('show')
    })

    $('#nonaktif-menu-btn').on('click', function() {
        $('#nonaktifModal').modal('show')
    })

    $('#aktif-menu-btn').on('click', function() {
        $('#aktifModal').modal('show')
    })

    $('#ubah-otoritas-form').on('submit', function(e) {
        $("#ubah-otoritas-form button[type=submit]").html('<image src="/assets/images/loader/loading-light.svg"/>')
        e.preventDefault();
        let roles = {
            pengelola: $('#otoritas-pengelola').is(':checked'),
            arsip: $('#otoritas-arsip-publik').is(':checked') ? 'publik' : 'semua',
            klasifikasi: $('#otoritas-klasifikasi').is(':checked'),
            aduan: $('#otoritas-aduan').is(':checked'),
        };

        let data = new FormData();
        data.append($('meta[name=token_name]').attr('content'), $('meta[name=token_hash]').attr('content'))
        data.append('roles', JSON.stringify(roles));
        axios.post($(this).attr('action'), data)
            .then(res => {
                // set csrf
                $('meta[name=token_hash]').attr('content', res.data.csrf)
                $('#ubahOtoritasModal').modal('hide');
                load();
            })
            .catch(err => {
                $('meta[name=token_hash]').attr('content', err.response.data.csrf)
            })
            .finally(() => {
                $('#ubah-otoritas-form button[type=submit]').html('Simpan')
            })
    });

    $('#nonaktif-form').on('submit', function(e) {
        $("#nonaktif-form button[type=submit]").html('<image src="/assets/images/loader/loading-light.svg"/>')
        e.preventDefault();
        let data = new FormData();
        data.append($('meta[name=token_name]').attr('content'), $('meta[name=token_hash]').attr('content'))
        axios.post($(this).attr('action'), data)
            .then(res => {
                alert('Pengelola berhasil dinonaktifkan.');
                location.reload();
            })
            .catch(e => {
                alert(e.response.data.message);
                $('#nonaktifModal').modal('hide');
            })
            .finally(() => {
                $("#nonaktif-form button[type=submit]").html('Yakin')
            })
    });

    $('#aktif-form').on('submit', function(e) {
        $("#aktif-form button[type=submit]").html('<image src="/assets/images/loader/loading-light.svg"/>')
        e.preventDefault();
        let data = new FormData();
        data.append($('meta[name=token_name]').attr('content'), $('meta[name=token_hash]').attr('content'))
        axios.post($(this).attr('action'), data)
            .then(res => {
                alert('Pengelola berhasil aktifkan.');
                location.reload();
            })
            .catch(e => {
                alert(e.response.data.message);
                $('#aktifModal').modal('hide');
            })
            .finally(() => {
                $("#aktif-form button[type=submit]").html('Yakin')
            })
    })

})
// load arsio by pengelola