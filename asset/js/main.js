$(document).ready(function () {
    $(document).on('click','#hapus',function (e) {
        e.preventDefault();
        var data=$(this).data('a');
        var url=$(this).attr('href');
        var confirm=window.confirm("Apakah anda ingin mengahapus data "+data+" ?");
        if (confirm==true){
            $.ajax({
                type:'GET',
                url:url,
                dataType:'JSON',
                cache:false,
                success:function (e) {
                    if (e=='success'){
                        alert('berhasil hapus data!');
                        setTimeout(function () {
                            location.reload();
                        },100);
                    }else{
                        alert('Gagal Hapus data'+e);
                    }
                }
            });
        }else{
            return false;
        }
    });
    $('a#out').click(function () {
        var confirm=window.confirm("Apakah anda ingin keluar ?");
        if (confirm == true){
            return true;
        }else{
            return false;
        }
    });
    $('form#form').on('submit',function (e) {
        e.preventDefault();
        var url=$(this).attr('action');
        var data=$(this).serialize();
        console.log("Form data:", data);
        
        $.ajax({
            url:url,
            data:data,
            dataType:'JSON',
            type:'POST',
            timeout: 15000,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend:function(){
                console.log("Sending request...");
                $("#buttonsimpan").html("<i class='fa fa-spinner fa-spin'></i> Mengirim...");
                $("input,#buttonsimpan,#buttonreset").attr('disabled',true);
            },
            success:function (response) {
                console.log("Response:", response);
                if (response && response.status == 'success'){
                    alert(response.message);
                    setTimeout(function () {
                        location.reload();
                    },500);
                }else if (response && response.status == 'error'){
                    alert('❌ ' + response.message);
                    console.error("Error response:", response);
                    $("#buttonsimpan").html("<i class='fa fa-save'></i> Simpan");
                    $("input,#buttonsimpan,#buttonreset").attr('disabled',false);
                }else{
                    alert('Response tidak valid');
                    console.error("Invalid response:", response);
                    $("#buttonsimpan").html("<i class='fa fa-save'></i> Simpan");
                    $("input,#buttonsimpan,#buttonreset").attr('disabled',false);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error - Status:", xhr.status, "Error:", error, "Response:", xhr.responseText);
                
                var errMsg = '';
                if (status === 'timeout') {
                    errMsg = '⏱️ Waktu tunggu habis (timeout). Cek koneksi database Anda!';
                } else if (xhr.status === 0) {
                    errMsg = '❌ Tidak bisa menghubungi server. Cek apakah server berjalan.';
                } else if (xhr.status === 500) {
                    errMsg = '❌ Error server (500). Cek error log.';
                } else if (xhr.status === 404) {
                    errMsg = '❌ File tidak ditemukan (404).';
                } else {
                    errMsg = '❌ Error: ' + error + ' (Status: ' + xhr.status + ')';
                }
                
                alert(errMsg);
                console.error("Full error response:", xhr.responseText);
                $("#buttonsimpan").html("<i class='fa fa-save'></i> Simpan");
                $("input,#buttonsimpan,#buttonreset").attr('disabled',false);
            }
        })
    })
    $('form#formlogin').on('submit', function(event) {
        event.preventDefault();
        var url=$(this).attr('action');
        var data=$(this).serialize();
        $.ajax({
            url:url,
            data:data,
            dataType:'JSON',
            type:'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend:function(){
                $("#buttonsimpan").html("process..");
                $("input,#buttonsimpan,#buttonreset").attr('disabled',true);
            },
            success:function(response){
                if (response.status == 'success') {
                    location.reload();
                }else{
                    $('#value').html(response.message);
                    $('#alert').slideDown('slow', function() {
                        setTimeout(function () {
                            $("#buttonsimpan").html("<i class='fa fa-lock'></i> Login");
                            $("input,#buttonsimpan,#buttonreset").attr('disabled',false);
                        },1500);
                    });
                }
            }
        });
    });
    $('#togglePassword').on('click', function () {
        var passwordInput = $('#password');
        var isHidden = passwordInput.attr('type') === 'password';

        passwordInput.attr('type', isHidden ? 'text' : 'password');
        $(this).attr('aria-pressed', isHidden ? 'true' : 'false');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        $(this).attr('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
    $('button#hidden').on('click',function () {
        $('ul.nav').slideToggle();
    })
    $('button#btn-dropdown').on('click',function () {
        $(this).next('#panel-dropdown').toggleClass('show');
    })
    $('#isiSubkriteria').load("./proses/proseslihat.php/?op=subkriteria");
    $('#pilih').change(function() {
        var value =$(this).val();
        $('#isiSubkriteria').hide().load("./proses/proseslihat.php/?op=subkriteria&id="+value).fadeIn('400');
    });
    $('#isiNilai').load("./proses/proseslihat.php/?op=nilai");
    $('#pilihNilai').change(function() {
        var value =$(this).val();
        $('#isiNilai').hide().load("./proses/proseslihat.php/?op=nilai&id="+value).fadeIn('400');
    });
    $("#pilihHasil").change(function() {
        var value=$(this).val();
        $("#valueHasil").hide("slow");
        document.cookie="pilih="+value+";expires=3600;path=/";
        if (getCookieData) {
            $("#valueHasil").load("./hasil.php").slideToggle("slow");
            $('button#btn-dropdown').attr('disabled', false);
        }
    });
    function getCookieData(){
        var data=getCookie("pilih");
        if (data==null && data=="") {
            return false;
        }else{
            return true;
        }
    }
    $('button#btn-dropdown').attr('disabled', true);
})