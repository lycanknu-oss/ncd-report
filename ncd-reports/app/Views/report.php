<!DOCTYPE html>
<html lang="th" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NCD Report | Phosai</title>
  <link rel="shortcut icon" href="<?= base_url('dist/img/favicon.png'); ?>" type="image/x-icon">
  
  <!-- Font Awesome & Google Fonts -->
  <link rel="stylesheet" href="<?= base_url('asset/fontawesome-free-6.6.0-web/css/all.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Prompt', 'sans-serif'],
          },
        }
      }
    }
  </script>

  <!-- External JS Libs -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
  <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.tailwindcss.css">
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.tailwindcss.js"></script>

  <style>
    /* Custom animation for floating bubbles */
    @keyframes float {
      0%, 100% { transform: translateY(0) scale(1); }
      50% { transform: translateY(-20px) scale(1.05); }
    }
    .animate-bubble {
      animation: float 8s ease-in-out infinite;
    }
    .animate-bubble-slow {
      animation: float 12s ease-in-out infinite reverse;
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans min-h-full relative overflow-x-hidden selection:bg-teal-500 selection:text-white">

  <!-- ================= BUBBLE BACKGROUND ================= -->
  <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
    <div class="absolute -top-10 -left-10 w-72 h-72 md:w-96 md:h-96 bg-teal-300/40 rounded-full filter blur-3xl animate-bubble"></div>
    <div class="absolute top-1/3 -right-10 w-80 h-80 md:w-[30rem] md:h-[30rem] bg-indigo-300/30 rounded-full filter blur-3xl animate-bubble-slow"></div>
    <div class="absolute -bottom-10 left-1/3 w-80 h-80 bg-sky-300/30 rounded-full filter blur-3xl animate-bubble"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <!-- ================= HEADER ================= -->
    <header class="mb-10">
      <div class="flex flex-col md:flex-row items-center justify-between pb-6 mb-8 border-b border-slate-200/60 backdrop-blur-sm">
        <a href="/" class="flex items-center space-x-3 group mb-4 md:mb-0">
          <div class="p-2.5 bg-emerald-500/10 text-emerald-600 rounded-xl group-hover:scale-105 transition-transform">
            <i class="fa-solid fa-scroll text-2xl"></i>
          </div>
          <span class="text-xl font-bold bg-gradient-to-r from-teal-700 to-emerald-600 bg-clip-text text-transparent">NCD Phosai Report</span>
        </a>

        <nav class="flex flex-wrap justify-center gap-1 sm:gap-2">
          <a class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-white/50 transition" href="#">Features</a>
          <a class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-white/50 transition" href="#">Enterprise</a>
          <a class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-white/50 transition" href="#">Support</a>
          <a class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-white/50 transition" href="#">Pricing</a>
        </nav>
      </div>

      <div class="text-center max-w-3xl mx-auto space-y-3">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
          ระบบรายงานทะเบียนผู้ป่วยโรคเรื้อรัง
        </h1>
        <p class="text-slate-600 text-base sm:text-lg font-light">
          ระบบรายงานทะเบียนผู้ป่วยโรคเรื้อรังสำหรับการออกหน่วยคลินิก NCD ใน รพ.สต. เขตพื้นที่อำเภอโพธิ์ไทร
        </p>
      </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="space-y-12">
      
      <!-- 3 CARDS GRID -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- CARD 1: SEARCH FORM -->
        <div class="bg-white/70 backdrop-blur-md rounded-2xl border border-white/60 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col transition hover:shadow-2xl hover:shadow-teal-100/50">
          <div class="px-6 py-4 bg-gradient-to-r from-teal-500 to-emerald-500 text-white flex items-center space-x-2">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h2 class="font-semibold text-lg">ค้นหาข้อมูล (SEARCH DATA)</h2>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <form class="space-y-4" action="" method="post" enctype="multipart/form-data" name="frmTab1" id="frmTab1">
              <div>
                <label for="hospcode" class="block text-sm font-medium text-teal-800 mb-1">
                  <i class="fa-solid fa-house-medical-circle-check text-teal-600 mr-1"></i> หน่วยบริการ
                </label>
                <select name="" id="hospcode" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none text-slate-700 text-sm transition" required>
                  <option value="" disabled selected>โปรดเลือก..</option> 
                </select>
              </div>              
              
              <div>
                <label for="dstart" class="block text-sm font-medium text-teal-800 mb-1">
                  <i class="fa-solid fa-calendar-days text-teal-600 mr-1"></i> วันออกหน่วย (Date Start)
                </label>
                <input type="text" name="" id="dstart" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none text-slate-700 text-sm transition" required autocomplete="off"> 
              </div>              
              
              <div>
                <label for="dend" class="block text-sm font-medium text-teal-800 mb-1">
                  <i class="fa-solid fa-calendar-days text-teal-600 mr-1"></i> วันออกหน่วย (Date End)
                </label>
                <input type="text" name="" id="dend" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white/80 focus:bg-white focus:ring-2 focus:ring-teal-500 focus:outline-none text-slate-700 text-sm transition" required autocomplete="off">
              </div>

              <div class="pt-2">
                <!-- GLASS BUTTON -->
                <button type="submit" class="w-full py-3 px-4 bg-teal-500/80 hover:bg-teal-600 text-white font-medium rounded-xl backdrop-blur-md shadow-lg shadow-teal-500/30 hover:shadow-teal-600/40 border border-teal-400/30 transition-all duration-200 active:scale-[0.98]">
                  ค้นหาข้อมูล
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- CARD 2: RESULT REPORT -->
        <div class="bg-white/70 backdrop-blur-md rounded-2xl border border-white/60 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col transition hover:shadow-2xl hover:shadow-emerald-100/50">
          <div class="px-6 py-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white flex items-center space-x-2">
            <i class="fa-solid fa-hospital-user"></i>
            <h2 class="font-semibold text-lg">รายงานข้อมูลการรักษา (NCD/DRUG)</h2>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <h3 class="text-base font-semibold text-emerald-800 mb-3 flex items-center">
              <i class="fa-regular fa-circle mr-2 text-xs"></i> ผลการค้นหา
            </h3>
            
            <div id="div1" class="flex-1 flex flex-col items-center justify-center min-h-[160px] bg-slate-50/50 rounded-xl p-4 border border-slate-100">
              <div class="text-center space-y-2" id="resultContainer">
                <p class="text-sm font-medium text-slate-500">Please Wait Loading....</p>
                <span class="inline-block text-xs text-slate-400">
                  Update: <time><?= date('Y-m-d H:i:s') ?></time>
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- CARD 3: GDRIVE HISTORY -->
        <div class="bg-white/70 backdrop-blur-md rounded-2xl border border-white/60 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col transition hover:shadow-2xl hover:shadow-sky-100/50">
          <div class="px-6 py-4 bg-gradient-to-r from-sky-500 to-indigo-500 text-white flex items-center space-x-2">
            <i class="fa-brands fa-google-drive"></i>
            <h2 class="font-semibold text-lg">ประวัติการค้นหาข้อมูล (GDrive)</h2>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <h3 class="text-base font-semibold text-sky-800 mb-3 flex items-center">
              <i class="fa-solid fa-arrow-up-right-from-square mr-2 text-xs"></i> อัปโหลดขึ้นระบบรับ-ส่งข้อมูล
            </h3>
            
            <div id="div2" class="space-y-4">
              <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-1">
                <p class="text-xs text-slate-600 font-medium">ระบบงานรับส่ง-ข้อมูล สสอ.โพธิ์ไทร...</p>
                <div class="text-xs">
                  <span class="text-slate-400">Link: </span>
                  <a href="https://forums.ssophosai.in.th/index.php?board=39.0" target="_blank" class="text-sky-600 hover:text-sky-700 hover:underline break-all">
                    https://forums.ssophosai.in.th/
                  </a>
                </div>
              </div>

              <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-1">
                <p class="text-xs text-slate-600 font-medium">ระบบอัปโหลดไฟล์ผ่าน Google Drive สสอ.โพธิ์ไทร...</p>
                <div class="text-xs">
                  <span class="text-slate-400">Link: </span>
                  <a href="https://drive.google.com/drive/u/0/my-drive" target="_blank" class="text-sky-600 hover:text-sky-700 hover:underline break-all">
                    https://drive.google.com/drive
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- TABLE SECTION -->
      <div class="bg-white/70 backdrop-blur-md rounded-2xl border border-white/60 shadow-xl shadow-slate-200/50 p-6">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800 text-center mb-6">
          รายงานข้อมูลการรักษา (NCD/DRUG)
        </h2>
        
        <?php $map = directory_map(WRITEPATH.'/uploads/', 0, true); ?>

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-slate-600" id="report_ncdTable">
            <thead class="text-xs text-slate-700 uppercase bg-slate-100/70 rounded-lg">
              <tr>
                <th scope="col" class="px-4 py-3 rounded-l-lg text-center">Hoscode</th>
                <th scope="col" class="px-4 py-3 text-center">หน่วยบริการ</th>
                <th scope="col" class="px-4 py-3 text-center">วันให้บริการ (DataStart)</th>
                <th scope="col" class="px-4 py-3 text-center">วันให้บริการ (DataEnd)</th>
                <th scope="col" class="px-4 py-3 rounded-r-lg text-center">ตัวเลือก</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php 
            foreach ($map as $key => $value) { 
              $file = explode('_', $value);
                $countArr = count($file);
                if($countArr > 2){
              ?>
                <tr class="hover:bg-teal-50/30 transition">
                <?php for ($i=0; $i < 4; $i++) { ?>
                  <td class="px-4 py-3 text-center font-medium text-slate-700"><?= $file[$i] ?? '' ?></td>
                <?php } ?>
                  <td class="px-4 py-3 text-center">
                    <!-- GLASS BUTTON TABLE -->
                    <a href="<?= base_url('writable/uploads/'.$value) ?>" class="inline-flex items-center px-3 py-1.5 text-xs font-medium bg-teal-500/80 hover:bg-teal-600 text-white rounded-lg backdrop-blur-sm shadow-md shadow-teal-500/20 transition">
                      <i class="fa-solid fa-download mr-1.5"></i> ดาวน์โหลด
                    </a>
                  </td>
                </tr>
              <?php }
            } ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="mt-16 pt-8 border-t border-slate-200/60 text-slate-500 text-sm">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
        <div class="space-y-3">
          <div class="w-8 h-8 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-600">
            <i class="fa-solid fa-hospital text-sm"></i>
          </div>
          <p class="text-xs text-slate-400">&copy; 2017–2024 NCD Phosai System</p>
        </div>
        
        <div>
          <h4 class="font-semibold text-slate-800 mb-3 text-xs uppercase tracking-wider">Features</h4>
          <ul class="space-y-2 text-xs">
            <li><a href="#" class="hover:text-teal-600 transition">Cool stuff</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Random feature</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Team feature</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-semibold text-slate-800 mb-3 text-xs uppercase tracking-wider">Resources</h4>
          <ul class="space-y-2 text-xs">
            <li><a href="#" class="hover:text-teal-600 transition">Resource</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Resource name</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Another resource</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-semibold text-slate-800 mb-3 text-xs uppercase tracking-wider">About</h4>
          <ul class="space-y-2 text-xs">
            <li><a href="#" class="hover:text-teal-600 transition">Team</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Locations</a></li>
            <li><a href="#" class="hover:text-teal-600 transition">Privacy & Terms</a></li>
          </ul>
        </div>
      </div>
    </footer>

  </div>

  <!-- ================= SCRIPTS ================= -->
  <script>
    $('#report_ncdTable').DataTable({
      responsive: true
    });

    $('#dstart').datepicker({
        uiLibrary: 'bootstrap5',
        format: 'dd/mm/yyyy'
    });
    $('#dend').datepicker({
        uiLibrary: 'bootstrap5',
        format: 'dd/mm/yyyy'
    });

    $(function(){
      $('#dstart').change(function(){
        $('#dend').val($(this).val());
        $('#div1').html('');
      });

      $('#frmTab1').on('submit', function(e) {
          e.preventDefault();

          // ตรวจสอบให้มั่นใจว่า ID ของ Form Input ตรงกับใน HTML จริง
          let hospcode = $('#hospcode').val(); // หรือ $('#data1').val()
          let dstart   = $('#dstart').val();   // หรือ $('#data2s').val()
          let dend     = $('#dend').val();     // หรือ $('#data2e').val()
          let hospname = $('#hospname').text(); // หรือ $('#data2').val()

          // Debug เช็คค่าก่อนส่งใน Console (เปิด F12 ดูได้)
          console.log('Sending Data:', { hospcode, dstart, dend, hospname });

          if (!hospcode) {
              alert('กรุณาเลือกหน่วยบริการก่อนทำการค้นหา');
              return;
          }

          $.ajax({
              url: '<?= base_url('api/call_report') ?>', // หรือ base_url('report/call_database')
              type: 'POST',
              data: {
                  hospcode: hospcode,
                  dstart: dstart,
                  dend: dend,
                  hospname: hospname
              },
              beforeSend: function() {
                  $('#resultContainer').html('<div class="text-center p-4">กำลังประมวลผลข้อมูล...</div>');
              },
              success: function(response) {
                  //$('#resultContainer').html(response);
                  swal("สำเร็จ!", "ค้นหาข้อมูลเรียบร้อยแล้ว", "success");
                  $('#resultContainer').html(response.viewHTML);
                  console.log('Response Data:', response);
              },
              error: function(xhr, status, error) {
                  console.error('XHR Response:', xhr.responseText);
                  alert('เกิดข้อผิดพลาด (' + xhr.status + '): ' + (xhr.responseJSON?.error || error));
              }
          });
      }); 
    });
  </script>
  <script>
    $(document).ready(function() {
    // โหลดรายชื่อหน่วยบริการจาก Controller
        $.ajax({
            url: '<?= base_url('api/get-hospitals') ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#hospcode').html('<option value="" disabled selected>กำลังดึงข้อมูลหน่วยบริการจาก MOPH...</option>');
            },
            success: function(response) {
                let options = '<option value="" disabled selected>โปรดเลือก..</option>';
                
                // ปรับชื่อคีย์ (Field) ตามโครงสร้าง JSON Response จริงของ HCODE 
                // ตัวอย่าง: item.hcode หรือ item.hoscode และ item.name หรือ item.hosname
                const list = response.data || response; 

                $.each(list, function(index, item) {
                    const code = item.col_d;
                    const name = item.col_a;
                    options += `<option value="${code}">${code} - ${name}</option>`;
                });

                $('#hospcode').html(options);
            },
            error: function(xhr, status, error) {
                console.error("HCODE API Error:", error);
                $('#hospcode').html('<option value="" disabled selected>เกิดข้อผิดพลาดในการโหลดหน่วยบริการ</option>');
                swal("แจ้งเตือน!", "ไม่สามารถดึงข้อมูลหน่วยบริการได้", "warning");
            }
        });
    });
</script>
</body>
</html>