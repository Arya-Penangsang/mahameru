$(function() {
    const base_url = "https://mahameru.wonosobokab.go.id";
    let is_fetching = false;
    let query = $('#search-input').val();
    let sort = $('#sort-input').val();
    let page = $('#current-page').val();

    const lampiranParser = (lampiran) => {
        if(['image/jpeg', 'image/png'].includes(lampiran.type)) {
            return `<img src="${base_url}${lampiran.url}" class="avatars__img" />`
        } else if(['video/mp4'].includes(lampiran.type)) {
            return `<img src="${base_url}/assets/images/mp4.png" class="avatars__img" />`
        } else if(['application/pdf'].includes(lampiran.type)) {
            return `<img src="${base_url}/assets/images/pdf.png" class="avatars__img" />`
        } else {
            return `<span class="avatars__others">+${lampiran.url}</span>`
        }
    }

    const getData = () => {
        if(is_fetching) {
            return;
        }

        // set fetching state
        $('#prev-page').attr('disabled', true);
        $('#next-page').attr('disabled', true);
        is_fetching = true;

        axios.get(`/api/public/arsip?q=${$('#search-input').val()}&s=${$('#sort-input').val()}&p=${$('#current-page').val()}&date_start=${$('#date-start').val()}&date_end=${$('#date-end').val()}`)
            .then(res => {
                const { total_page, data } = res.data;
                // reset table
                $('#arsip-table>tbody').html('')
                
                // set page
                $('#total-page').html('dari '+total_page)

                // batasin min page
                if($('#current-page').val() == 1) {
                    $('#prev-page').attr('disabled', true);
                } else {
                    $('#prev-page').attr('disabled', false);
                }

                // batasin max page
                if($('#current-page').val() == total_page) {
                    $('#next-page').attr('disabled', true);
                } else {
                    $('#next-page').attr('disabled', false);
                }

                if(data.length == 0) {
                    $('#next-page').attr('disabled', true);
                    $('#prev-page').attr('disabled', true);
                }

                // set content
                res.data.data.forEach(item => {
                    $('#arsip-table>tbody').append(`
                    <tr data-id="${item.id}" role="button">
                        <td>${item.nomor}</td>
                        <td>
                            <small style="font-weight: 600">${item.pencipta}</small> <br/>
                            <span style="font-weight: 600">${item.klasifikasi.kode}. ${item.klasifikasi.nama.toUpperCase()}</span> <br/>
                            <small style="color: #666">${item.tahun} - ${item.informasi.length > 100 ? item.informasi.toString().substring(0, 100)+'..' : item.informasi }</small>
                        </td>
                        <td>
                            <ul class="avatars">
                                ${item.lampirans.map(lampiran => lampiranParser(lampiran)).join('')}
                            </ul>
                        </td>
                    </tr>
                    `)
                })
            })
            .finally(() => {
                is_fetching = false;
            })
    }

    // delegate tr click
    $(document).on('click', 'tr', function() {
        let id = $(this).data('id');
        if(id) {
            window.location.href = '/arsip/'+id;
        }
    })

    // get data on ready
    getData();

    // get data on search
    $('#search-input').on('keyup', debounce(function() {
        $('#current-page').val(1);
        getData();
    }))

    // get data on sort
    $('#sort-input').on('change', function() {
        getData();
    })

    // get data on prev click
    $('#prev-page').on('click', function() {
        $('#current-page').val($('#current-page').val()*1 - 1);
        getData();
    })

    // get data on next click
    $('#next-page').on('click', function() {
        $('#current-page').val($('#current-page').val()*1 + 1);
        getData();
    });

    $('#current-page').on('keyup paste', function() {
        $(this).val($(this).val().replace(/[^0-9]/gi, ''))
    })
    $('#current-page').on('keyup paste', debounce(function() {
        getData();
    }, 300))
    $('#date-start').on('change', function() {
        getData()
    })
    $('#date-end').on('change', function() {
        getData()
    })

    //reset table
    $('#reset-table').on('click', function() {
        $('#current-page').val(1);
        $('#search-input').val('');
        $('#sort-input').val('terbaru');
        getData('', 'terbaru');
    })

    $('#bukuTamuForm').on('submit', function(e) {
        e.preventDefault();

        if(!$('#email_visitor_input').val()) return;
        if(!$('#nama_visitor_input').val()) return;
        if(!$('#usia_visitor_input').val()) return;
        if(!$('#pekerjaan_visitor_input').val()) return;
        if(!$('#alamat_visitor_input').val()) return;

        let data = new FormData();
        data.append($('meta[name=token_name]').attr('content'), $('meta[name=token_hash]').attr('content'))
        data.append('email', $('#email_visitor_input').val())
        data.append('nama', $('#nama_visitor_input').val())
        data.append('usia', $('#usia_visitor_input').val())
        data.append('pekerjaan', $('#pekerjaan_visitor_input').val())
        data.append('alamat', $('#alamat_visitor_input').val())

        axios.post(`/api/public/buku-tamu/create`, data)
            .then(res => {
                location.reload()
            })
            .catch(e => {
                $('#buku-tamu-error').text('Periksa kembali form anda.')
                $('meta[name=token_hash]').attr('content', e.response.data.csrf)
                setTimeout(() => {
                    location.reload()
                }, 2000);
            })
    })
})