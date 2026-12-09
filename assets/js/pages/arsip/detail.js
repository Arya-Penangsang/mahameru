$(function() {
    const base_url = "https://mahameru.wonosobokab.go.id";

    $('.my-masonry-grid').masonryGrid({
        'columns': 3
    })

    $('.card-body-lampiran').height($('.card-body-lampiran').width() * 1)

    const lampiranParser = (lampiran) => {
        if(['image/jpeg', 'image/png'].includes(lampiran.type)) {
            return `<img 
                data-id="${lampiran.id}" 
                data-url="${base_url}${lampiran.url}" 
                class="lampiran lampiran-${lampiran.id} my-masonry-grid-item p-1" 
                style="max-width: 100%;" 
                src="${base_url}${lampiran.url}">`
        } else if(['video/mp4'].includes(lampiran.type)) {
            return `<img 
                data-id="${lampiran.id}" 
                data-url="${base_url}${lampiran.url}" 
                data-type="${lampiran.type}" 
                class="lampiran lampiran-${lampiran.id} my-masonry-grid-item p-1" 
                style="max-width: 100%" 
                src="/assets/images/mp4.png">`
        } else if(['application/pdf'].includes(lampiran.type)) {
            return `<img 
                data-id="${lampiran.id}" 
                data-url="${base_url}${lampiran.url}" 
                data-type="${lampiran.type}" 
                class="lampiran lampiran-${lampiran.id} my-masonry-grid-item p-1" 
                style="max-width: 100%" 
                src="/assets/images/pdf.png">`
        }
    }

    $(document).on('click', '.lampiran', function() {
        if($(this).data('type') == 'video/mp4') {
            $('#lampiranFile').html(`
                <video id="lampiranVideo" width="640" height="360" controls>
                    <source src="${$(this).data('url')}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            `)
        } else if($(this).data('type') == 'application/pdf') {
            $('#lampiranFile').html(`<iframe src="${$(this).data('url')}" style="width: 80vw; height: 80vh">`)
        } else {
            $('#lampiranFile').html(`<img src="${$(this).data('url')}" style="max-width: 100%; max-height: 80vh">`)
        }
        $('#lampiranDetailModal').modal('show')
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