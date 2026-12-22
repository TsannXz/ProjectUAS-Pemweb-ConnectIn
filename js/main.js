/*
 * CONNECTIN MAIN.JS
 * Mengatur navigasi halaman, paket dinamis, kalkulator rekomendasi,
 * pemilihan paket, validasi form, dan pengiriman pengajuan.
 */
$(function(){
  var $main=$('#main-content');
  var berandaTemplate=$main.html();
  var daftarPaket=[];
  var PAGES={paket:'paket.html',daftar:'daftar.html'};

  function escapeHtml(value){
    return String(value==null?'':value).replace(/[&<>"']/g,function(c){
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c];
    });
  }
  function formatRupiah(value){
    return 'Rp'+Number(value||0).toLocaleString('id-ID');
  }
  function capitalize(value){
    return String(value).replace(/\b\w/g,function(c){return c.toUpperCase();});
  }
  function setActiveLink(page){
    $('.side-nav a').removeClass('active');
    $('.side-nav a[data-route="'+page+'"]').addClass('active');
  }
  function setActiveSection(section){
    $('.side-nav a').removeClass('active');
    $('.side-nav a[data-section="'+section+'"]').addClass('active');
  }
  function openDrawer(){
    $('#sidebar').addClass('drawer open');
    $('#sidebarOverlay').addClass('open');
  }
  function closeDrawer(){
    $('#sidebar').removeClass('open');
    $('#sidebarOverlay').removeClass('open');
  }
  $(document).on('click','#drawerToggle',openDrawer);
  $(document).on('click','#sidebarOverlay',closeDrawer);
  $(document).on('click','.side-nav a[data-section]',function(){
    setActiveSection($(this).data('section'));
    closeDrawer();
  });
  function updateActiveSectionOnScroll(){
    if(window.location.hash.indexOf('#/')===0)return;
    var ids=['tentang','promo','wilayah','kontak'];
    var current='';
    var marker=window.scrollY+Math.min(window.innerHeight*0.35,240);
    ids.forEach(function(id){
      var el=document.getElementById(id);
      if(el&&el.getBoundingClientRect().top+window.scrollY<=marker)current=id;
    });
    if(current)setActiveSection(current);else setActiveLink('beranda');
  }
  $(window).on('scroll',updateActiveSectionOnScroll);

  // Mengambil paket aktif dari database melalui API.
  function muatPaket(callback){
    $.ajax({url:'api/paket.php',method:'GET',dataType:'json',cache:false})
      .done(function(res){
        daftarPaket=res&&res.status==='success'&&Array.isArray(res.data)?res.data:[];
        if(typeof callback==='function')callback();
      })
      .fail(function(){
        daftarPaket=[];
        if(typeof callback==='function')callback();
      });
  }

  // Menampilkan kartu paket pada halaman paket.
  function renderPaket(){
    var $target=$('#pkgCards');
    if(!$target.length)return;
    if(!daftarPaket.length){
      $target.html('<p class="loading">Belum ada paket aktif atau data gagal dimuat.</p>');
      $('#pkgLoadError').show();
      return;
    }
    $('#pkgLoadError').hide();
    var html='';
    daftarPaket.forEach(function(p){
      var fasilitas=Array.isArray(p.fasilitas)?p.fasilitas:[];
      html+='<article class="pkg-row'+(p.unggulan?' featured':'')+'" data-pkg="'+escapeHtml(p.id_paket)+'">';
      html+='<div><span class="tag">'+escapeHtml(p.nama_paket)+'</span><div class="speed">'+escapeHtml(p.kecepatan)+'</div></div>';
      html+='<div class="price">'+formatRupiah(p.harga)+'<small>/bulan</small></div><ul>';
      if(fasilitas.length){
        fasilitas.forEach(function(item){html+='<li>'+escapeHtml(item)+'</li>';});
      }else{
        html+='<li>'+escapeHtml(p.deskripsi||'Informasi paket tersedia.')+'</li>';
      }
      html+='</ul><a href="#/daftar" class="btn '+(p.unggulan?'btn-primary':'btn-dark')+'" data-route="daftar" data-prefill="'+escapeHtml(p.id_paket)+'">Berlangganan</a></article>';
    });
    $target.html(html);
  }

  // Menampilkan pilihan paket pada form pendaftaran.
  function renderPilihanPaket(){
    var $target=$('#pickPkgList');
    if(!$target.length)return;
    if(!daftarPaket.length){
      $target.html('<p class="loading">Paket aktif belum tersedia. Silakan coba lagi nanti.</p>');
      return;
    }
    var html='';
    daftarPaket.forEach(function(p){
      html+='<label class="pick-pkg" data-pkg="'+escapeHtml(p.id_paket)+'"><div>';
      html+='<div class="name">'+escapeHtml(p.nama_paket)+'</div>';
      html+='<div class="meta">'+escapeHtml(p.kecepatan)+' — '+formatRupiah(p.harga)+'/bulan</div>';
      html+='</div><input type="radio" name="pick_paket" value="'+escapeHtml(p.id_paket)+'"></label>';
    });
    $target.html(html);
  }

  // Mengisi tabel perbandingan paket di halaman beranda.
  function renderPerbandinganBeranda(){
    var $body=$('#homePackageCompare');
    if(!$body.length)return;
    if(!daftarPaket.length){
      var jumlahKolom=$body.closest('table').find('thead th').length||4;
      $body.html('<tr><td colspan="'+jumlahKolom+'">Data paket belum tersedia.</td></tr>');
      return;
    }
    var html='';
    daftarPaket.forEach(function(p){
      html+='<tr><th>'+escapeHtml(p.nama_paket)+'</th><td>'+escapeHtml(p.kecepatan)+'</td><td>'+formatRupiah(p.harga)+'</td><td>'+escapeHtml(p.deskripsi||'—')+'</td></tr>';
    });
    $body.html(html);
  }

  // Memuat halaman sesuai menu yang dipilih.
  function loadPage(page,prefillPaket){
    closeDrawer();
    if(page==='beranda'){
      $main.html(berandaTemplate);
      setActiveLink('beranda');
      muatPaket(renderPerbandinganBeranda);
      window.scrollTo({top:0,behavior:'smooth'});
      return;
    }
    var url=PAGES[page];
    if(!url)return;
    $main.html('<div class="loading">Memuat halaman...</div>');
    setActiveLink(page);
    $.ajax({url:url,method:'GET',dataType:'html'})
      .done(function(html){
        $main.html(html);
        window.scrollTo({top:0,behavior:'smooth'});
        muatPaket(function(){
          if(page==='paket')renderPaket();
          if(page==='daftar'){
            renderPilihanPaket();
            if(prefillPaket)selectPaket(prefillPaket);
          }
        });
      })
      .fail(function(){
        $main.html('<div class="container" style="padding:80px 0;"><div class="alert alert-error show">Gagal memuat halaman. Jalankan website melalui server lokal seperti XAMPP.</div></div>');
      });
  }
  $(document).on('click','[data-route]',function(e){
    e.preventDefault();
    loadPage($(this).data('route'),$(this).attr('data-prefill'));
  });

  // Simulasi cek ketersediaan wilayah.
  var WILAYAH_TERSEDIA=['surabaya','sidoarjo','gresik','malang','jakarta'];
  $(document).on('click','#btnCekWilayah',function(){
    var kota=$('#regionInput').val().trim().toLowerCase();
    var $result=$('#regionResult');
    if(!kota){
      $result.removeClass('ok').addClass('no show').text('Masukkan nama kota atau kabupaten terlebih dahulu.');
    }else if(WILAYAH_TERSEDIA.indexOf(kota)>-1){
      $result.removeClass('no').addClass('ok show').text('Kabar baik! Layanan Connectin sudah tersedia di '+capitalize(kota)+'.');
    }else{
      $result.removeClass('ok').addClass('no show').text('Mohon maaf, Connectin belum tersedia di '+capitalize(kota)+'. Silakan hubungi kami untuk info perluasan wilayah.');
    }
  });

  // Menghitung rekomendasi berdasarkan perangkat dan kebutuhan.
  $(document).on('click','#btnSimulasi',function(){
    var devices=parseInt($('#simDevices').val(),10)||0;
    var usage=$('#simUsage').val();
    if(devices<1||devices>30){
      $('#simPkgName').text('Input tidak valid');
      $('#simReason').text('Masukkan jumlah perangkat antara 1 sampai 30.');
      return;
    }
    if(!daftarPaket.length){
      $('#simPkgName').text('Paket belum tersedia');
      $('#simReason').text('Data paket gagal dimuat. Silakan muat ulang halaman.');
      return;
    }
    var score=devices+(usage==='gaming'?5:usage==='streaming'?3:usage==='kerja'?2:0);
    var index=score<=4?0:score<=9?Math.min(1,daftarPaket.length-1):daftarPaket.length-1;
    var p=daftarPaket[index];
    $('#simPkgName').text(p.nama_paket+' — '+p.kecepatan);
    $('#simReason').text('Berdasarkan '+devices+' perangkat dan kebutuhan '+usage+', paket '+p.nama_paket+' dapat menjadi pilihan.');
    $('.pkg-row').removeClass('recommended');
    $('.pkg-row').filter(function(){return String($(this).attr('data-pkg'))===String(p.id_paket);}).addClass('recommended');
  });

  // Mengambil promo aktif dari database sesuai paket yang dipilih.
  var promoRequest=0;

  function updatePromoOptions(paket){
    var $promo=$('#inpPromo');
    var $hint=$('#promoHint');
    var requestId=++promoRequest;

    $promo.prop('disabled',true).html('<option value="">Memuat promo...</option>');

    if(!paket){
      $promo.html('<option value="">Pilih paket terlebih dahulu</option>');
      $hint.text('Promo yang tersedia menyesuaikan paket yang dipilih.');
      return;
    }

    $.ajax({
      url:'api/promo.php',
      method:'GET',
      data:{id_paket:paket},
      dataType:'json',
      cache:false
    }).done(function(res){
      if(requestId!==promoRequest)return;

      if(!res||res.status!=='success'||!Array.isArray(res.data)){
        $promo.html('<option value="">Promo gagal dimuat</option>');
        $hint.text('Silakan coba pilih ulang paket.');
        return;
      }

      var html='<option value="">Tanpa promo</option>';

      res.data.forEach(function(p){
        var label=p.nama_promo+' ('+p.label_diskon+')';
        html+='<option value="'+escapeHtml(p.kode_promo)+'">'+escapeHtml(label)+'</option>';
      });

      $promo.html(html);
      $promo.prop('disabled',false);

      if(res.data.length===0){
        $promo.html('<option value="">Tidak ada promo untuk paket ini</option>');
        $promo.prop('disabled',true);
        $hint.text('Saat ini belum ada promo aktif untuk paket yang dipilih.');
      }else{
        $hint.text('Tersedia '+res.data.length+' promo untuk paket ini.');
      }
    }).fail(function(){
      if(requestId!==promoRequest)return;

      $promo.html('<option value="">Gagal memuat promo</option>');
      $hint.text('Tidak dapat mengambil data promo dari server.');
    });
  }

  // Memilih paket dan mengisi input tersembunyi.
  function selectPaket(paket){
    var exists=daftarPaket.some(function(p){return String(p.id_paket)===String(paket);});
    if(!exists)return;
    $('.pick-pkg').removeClass('selected');
    $('.pick-pkg').filter(function(){return String($(this).attr('data-pkg'))===String(paket);}).addClass('selected').find('input[type="radio"]').prop('checked',true);
    $('#inpPaket').val(paket);
    $('#paketErrorMsg').hide();
    updatePromoOptions(paket);
  }
  $(document).on('click','.pick-pkg',function(){
    selectPaket($(this).attr('data-pkg'));
  });

  // Mengatur tampilan langkah pertama dan kedua.
  function goToStep(number){
    $('.step-panel').removeClass('active');
    $('.step-panel[data-step="'+number+'"]').addClass('active');
    $('.step-dot').removeClass('current done');
    $('.step-dot[data-step-dot="'+number+'"]').addClass('current');
    if(number===2)$('.step-dot[data-step-dot="1"]').addClass('done');
    window.scrollTo({top:0,behavior:'smooth'});
  }
  $(document).on('click','#btnNextStep',function(){
    if(!$('#inpPaket').val()){
      $('#paketErrorMsg').show();
      return;
    }
    goToStep(2);
  });
  $(document).on('click','#btnPrevStep',function(){goToStep(1);});

  // Memeriksa seluruh input pelanggan sebelum dikirim.
  function showError($field,show){$field.toggleClass('error',show);}
  function validateDaftar(){
    var ok=true;
    if(!$('#inpPaket').val()){
      goToStep(1);
      $('#paketErrorMsg').show();
      return false;
    }
    var nama=$('#inpNama').val().trim();
    showError($('#fNama'),nama.length<3||nama.length>100);
    if(nama.length<3||nama.length>100)ok=false;
    var hp=$('#inpHp').val().trim();
    var hpValid=/^(08|\+628)[0-9]{8,11}$/.test(hp);
    showError($('#fHp'),!hpValid);
    if(!hpValid)ok=false;
    var email=$('#inpEmail').val().trim();
    var emailValid=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    showError($('#fEmail'),!emailValid);
    if(!emailValid)ok=false;
    var alamat=$('#inpAlamat').val().trim();
    showError($('#fAlamat'),alamat.length<10);
    if(alamat.length<10)ok=false;
    return ok;
  }

  // Mengirim pengajuan ke server dan menampilkan hasilnya.
  $(document).on('submit','#formDaftar',function(e){
    e.preventDefault();
    $('#formSuccess,#formFailed').removeClass('show');
    if(!validateDaftar())return;
    var payload={
      nama_pelanggan:$('#inpNama').val().trim(),
      no_hp:$('#inpHp').val().trim(),
      email:$('#inpEmail').val().trim(),
      alamat_pemasangan:$('#inpAlamat').val().trim(),
      id_paket:$('#inpPaket').val(),
      id_promo:$('#inpPromo').val(),
      catatan:$('#inpCatatan').val().trim()
    };
    var $btn=$('#btnSubmitDaftar').prop('disabled',true).text('Mengirim...');
    $.ajax({
      url:'api/submit_pengajuan.php',
      method:'POST',
      data:JSON.stringify(payload),
      contentType:'application/json',
      dataType:'json'
    }).done(function(res){
      if(res&&res.status==='success'){
        $('#formSuccess').addClass('show');
        $('#formDaftar')[0].reset();
        $('.pick-pkg').removeClass('selected');
        $('#inpPaket').val('');
        updatePromoOptions('');
        goToStep(1);
      }else{
        $('#formFailed').text(res&&res.message?res.message:'Pengajuan gagal dikirim.').addClass('show');
      }
    }).fail(function(xhr){
      var message=xhr.responseJSON&&xhr.responseJSON.message?xhr.responseJSON.message:'Tidak dapat menghubungi server. Pastikan Apache dan MySQL XAMPP aktif.';
      $('#formFailed').text(message).addClass('show');
    }).always(function(){
      $btn.prop('disabled',false).text('Kirim Pengajuan');
    });
  });

  // Memuat data paket untuk tabel beranda saat website pertama kali dibuka.
  muatPaket(renderPerbandinganBeranda);
});
