<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เหมียวเหมียว คาเฟ่ - Meow Meow Cat Cafe</title>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Kanit & Prompt สำหรับภาษาไทยที่อ่านง่ายและน่ารัก -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Tone.js สำหรับสร้างเสียงเหมียวและเสียงเอฟเฟกต์น่ารักๆ -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/tone/14.8.49/Tone.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Kanit', 'sans-serif'],
          },
          colors: {
            cream: {
              50: '#FFFDF9',
              100: '#FDF8F0',
              200: '#F8EFE0',
              300: '#EFE0C9',
            },
            latte: {
              400: '#C8A98E',
              500: '#B08968',
              600: '#9C6644',
              700: '#7F5539',
              800: '#5C3D28',
            },
            pastelPink: {
              100: '#FFF0F3',
              200: '#FFCCD5',
              400: '#FF758F',
              500: '#FF4D6D',
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      background-color: #FDF8F0;
      color: #5C3D28;
      scroll-behavior: smooth;
    }

    /* แอนิเมชันหัวใจลอยเวลาลูบหัวน้องแมว */
    @keyframes floatUp {
      0% {
        opacity: 1;
        transform: translateY(0) scale(0.8) rotate(0deg);
      }
      50% {
        transform: translateY(-40px) scale(1.2) rotate(10deg);
      }
      100% {
        opacity: 0;
        transform: translateY(-90px) scale(1) rotate(-10deg);
      }
    }

    .floating-heart {
      position: absolute;
      pointer-events: none;
      animation: floatUp 1.2s ease-out forwards;
      z-index: 60;
    }

    /* แอนิเมชันเด้งดึ๋งตอนกดปุ่มหรืออัปเดตตะกร้า */
    @keyframes popIn {
      0% { transform: scale(0.95); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    .animate-pop {
      animation: popIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #FDF8F0;
    }
    ::-webkit-scrollbar-thumb {
      background: #D5BDAF;
      border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #B08968;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-pastelPink-200 selection:text-latte-800">

  <!-- ==================== 1. HEADER & NAVIGATION ==================== -->
  <header class="sticky top-0 z-40 bg-cream-50/90 backdrop-blur-md border-b border-cream-300 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
      
      <!-- โลโก้และชื่อร้าน -->
      <a href="#" class="flex items-center gap-3 group">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-latte-500 to-latte-700 flex items-center justify-center text-white shadow-md group-hover:scale-105 transition-transform">
          <!-- SVG ไอคอนอุ้งเท้าแมว -->
          <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
            <path d="M12 10c-2.5 0-4.5 2-4.5 4.5 0 1.8 1.2 3.5 3 3.5.7 0 1.1-.3 1.5-.3s.8.3 1.5.3c1.8 0 3-1.7 3-3.5 0-2.5-2-4.5-4.5-4.5zm-5.5-1.5c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm11 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-8-2.5c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm5 0c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
          </svg>
        </div>
        <div>
          <h1 class="text-lg sm:text-xl font-bold text-latte-800 leading-tight">เหมียวเหมียว คาเฟ่</h1>
          <p class="text-xs text-latte-500 font-medium">Meow Meow Cat Cafe</p>
        </div>
      </a>

      <!-- แถบสลับโหมด / เลื่อนดูหมวดหมู่ -->
      <nav class="flex items-center bg-cream-200 p-1 rounded-2xl border border-cream-300 order-3 sm:order-2 w-full sm:w-auto justify-center">
        <button onclick="switchTab('all')" id="tab-all" class="tab-btn active px-3.5 py-1.5 rounded-xl text-sm font-medium transition-all bg-white text-latte-800 shadow-sm">
          ทั้งหมด
        </button>
        <button onclick="switchTab('cats')" id="tab-cats" class="tab-btn px-3.5 py-1.5 rounded-xl text-sm font-medium text-latte-600 hover:text-latte-800 transition-all">
          🐾 น้องแมวประจำร้าน
        </button>
        <button onclick="switchTab('drinks')" id="tab-drinks" class="tab-btn px-3.5 py-1.5 rounded-xl text-sm font-medium text-latte-600 hover:text-latte-800 transition-all">
          🧋 เมนูเครื่องดื่ม
        </button>
      </nav>

      <!-- ปุ่มเปิดตะกร้าสินค้า -->
      <button onclick="toggleCart(true)" class="order-2 sm:order-3 relative flex items-center gap-2 bg-latte-700 hover:bg-latte-800 text-white px-4 py-2.5 rounded-2xl font-medium text-sm shadow-md hover:shadow-lg transition-all active:scale-95">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
        <span class="hidden sm:inline">ตะกร้าของฉัน</span>
        <span id="cart-badge" class="bg-pastelPink-400 text-white text-xs font-bold px-2 py-0.5 rounded-full min-w-[22px] text-center shadow-sm">
          0
        </span>
      </button>

    </div>
  </header>

  <!-- ==================== HERO BANNER ==================== -->
  <section class="relative overflow-hidden bg-gradient-to-b from-cream-200/70 to-cream-100 border-b border-cream-300/60">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 flex flex-col md:flex-row items-center justify-between gap-8">
      <div class="text-center md:text-left max-w-xl space-y-4">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-pastelPink-100 text-pastelPink-500 text-xs font-semibold border border-pastelPink-200">
          ✨ ยินดีต้อนรับสู่โลกของคนรักแมวและกาแฟหอมกรุ่น
        </span>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-latte-800 leading-tight">
          จิบเครื่องดื่มแก้วโปรด <br>
          <span class="text-latte-600">ฮีลใจไปกับน้องเหมียว</span>
        </h2>
        <p class="text-latte-600 text-sm sm:text-base leading-relaxed">
          แวะมาทำความรู้จักกับพนักงานต้อนรับขนปุยทั้ง 6 ตัว กดดูนิสัยส่วนตัว ลูบหัวให้อาหารทิพย์ พร้อมเลือกสั่งเครื่องดื่มสูตรพิเศษที่ปรับระดับความหวานได้ตามใจคุณ
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
          <a href="#cats-section" onclick="switchTab('all')" class="px-6 py-3 rounded-2xl bg-latte-700 hover:bg-latte-800 text-white font-medium text-sm shadow-md transition-all">
            เล่นกับน้องแมว 🐾
          </a>
          <a href="#drinks-section" onclick="switchTab('all')" class="px-6 py-3 rounded-2xl bg-white hover:bg-cream-200 text-latte-800 border border-cream-300 font-medium text-sm shadow-sm transition-all">
            ดูเมนูเครื่องดื่ม ☕
          </a>
        </div>
      </div>

      <!-- ภาพประกอบ Hero SVG น้องแมวกับแก้วกาแฟ -->
      <div class="w-56 h-56 sm:w-64 sm:h-64 bg-cream-50 rounded-full border-4 border-cream-300 shadow-inner flex items-center justify-center relative shrink-0">
        <svg viewBox="0 0 200 200" class="w-48 h-48">
          <!-- หูแมว -->
          <polygon points="45,85 55,30 90,65" fill="#D4A373"/>
          <polygon points="53,78 58,42 82,65" fill="#FFCCD5"/>
          <polygon points="155,85 145,30 110,65" fill="#D4A373"/>
          <polygon points="147,78 142,42 118,65" fill="#FFCCD5"/>
          <!-- หัวแมว -->
          <ellipse cx="100" cy="105" rx="62" ry="52" fill="#E6CCB2"/>
          <!-- ลายหน้าผาก -->
          <path d="M90,58 L90,72 M100,55 L100,74 M110,58 L110,72" stroke="#B08968" stroke-width="4" stroke-linecap="round"/>
          <!-- ตา -->
          <circle cx="76" cy="100" r="8" fill="#4A3525"/>
          <circle cx="73" cy="97" r="2.5" fill="#FFFFFF"/>
          <circle cx="124" cy="100" r="8" fill="#4A3525"/>
          <circle cx="121" cy="97" r="2.5" fill="#FFFFFF"/>
          <!-- แก้มชมพู -->
          <ellipse cx="62" cy="112" rx="8" ry="5" fill="#FFCCD5" opacity="0.8"/>
          <ellipse cx="138" cy="112" rx="8" ry="5" fill="#FFCCD5" opacity="0.8"/>
          <!-- จมูกและปาก -->
          <polygon points="95,110 105,110 100,116" fill="#FF758F"/>
          <path d="M100,116 Q92,124 86,118 M100,116 Q108,124 114,118" fill="none" stroke="#5C3D28" stroke-width="2.5" stroke-linecap="round"/>
          <!-- หนวด -->
          <line x1="35" y1="102" x2="55" y2="105" stroke="#9C6644" stroke-width="2" stroke-linecap="round"/>
          <line x1="35" y1="112" x2="55" y2="112" stroke="#9C6644" stroke-width="2" stroke-linecap="round"/>
          <line x1="165" y1="102" x2="145" y2="105" stroke="#9C6644" stroke-width="2" stroke-linecap="round"/>
          <line x1="165" y1="112" x2="145" y2="112" stroke="#9C6644" stroke-width="2" stroke-linecap="round"/>
          <!-- แก้วกาแฟด้านหน้า -->
          <rect x="75" y="135" width="50" height="45" rx="8" fill="#FFFFFF" stroke="#B08968" stroke-width="3"/>
          <path d="M125,145 C138,145 138,168 125,168" fill="none" stroke="#B08968" stroke-width="4" stroke-linecap="round"/>
          <circle cx="100" cy="157" r="8" fill="#FFCCD5"/>
        </svg>
        <div class="absolute -bottom-2 bg-white px-4 py-1 rounded-full border border-cream-300 shadow-sm text-xs font-semibold text-latte-700">
          เปิดบริการทุกวัน 10:00 - 20:00 น.
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 space-y-16">

    <!-- ==================== 2. โซนน้องแมวประจำร้าน ==================== -->
    <section id="cats-section" class="scroll-mt-24 transition-all">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-pastelPink-500">Our Furry Staff</span>
          <h3 class="text-2xl sm:text-3xl font-bold text-latte-800">🐾 น้องแมวประจำร้าน (6 ตัว)</h3>
        </div>
        <p class="text-sm text-latte-600">กดปุ่ม <span class="font-semibold text-latte-800">"ดูข้อมูลน้องแมว"</span> เพื่อทำความรู้จักและลูบหัวน้องได้เลย!</p>
      </div>

      <!-- Grid แสดงการ์ดน้องแมว 6 ตัว -->
      <div id="cats-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- การ์ดจะถูกสร้างด้วย JavaScript -->
      </div>
    </section>

    <!-- เส้นคั่นตกแต่ง -->
    <div id="section-divider" class="flex items-center justify-center gap-4 text-cream-300">
      <div class="h-px bg-cream-300 flex-1"></div>
      <span class="text-latte-400 text-lg">🐾 ☕ 🐾</span>
      <div class="h-px bg-cream-300 flex-1"></div>
    </div>

    <!-- ==================== 3. โซนเมนูเครื่องดื่มและขนม ==================== -->
    <section id="drinks-section" class="scroll-mt-24 transition-all">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-latte-500">Signature Menu</span>
          <h3 class="text-2xl sm:text-3xl font-bold text-latte-800">🧋 เมนูเครื่องดื่มซิกเนเจอร์</h3>
        </div>
        <p class="text-sm text-latte-600">เลือกระดับความหวานที่ชอบ แล้วกดเพิ่มลงตะกร้าได้เลย</p>
      </div>

      <!-- Grid แสดงเมนูเครื่องดื่ม 6 รายการ -->
      <div id="drinks-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- การ์ดเมนูจะถูกสร้างด้วย JavaScript -->
      </div>
    </section>

  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-cream-200 border-t border-cream-300 py-8 mt-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 text-center space-y-2">
      <p class="font-bold text-latte-800 text-base">🐾 เหมียวเหมียว คาเฟ่ (Meow Meow Cat Cafe)</p>
      <p class="text-xs text-latte-600">พื้นที่แห่งความสุขของคนรักแมวและเครื่องดื่มรสละมุน • ล้างมือก่อนเล่นกับน้องแมวทุกครั้งนะครับ</p>
    </div>
  </footer>

  <!-- ==================== MODAL 1: หน้าต่างข้อมูลน้องแมว (Interactive) ==================== -->
  <div id="cat-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-latte-800/50 backdrop-blur-sm">
    <div id="cat-modal-content" class="relative bg-cream-50 w-full max-w-md rounded-3xl border-2 border-cream-300 shadow-2xl overflow-hidden animate-pop">
      
      <!-- ปุ่มปิด Modal -->
      <button onclick="closeCatModal()" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-latte-700 flex items-center justify-center shadow-sm border border-cream-300 transition-transform active:scale-90">
        ✕
      </button>

      <!-- ส่วนหัวการ์ดแมว -->
      <div id="modal-cat-banner" class="pt-8 pb-6 px-6 text-center relative">
        <div id="modal-cat-avatar" class="w-32 h-32 mx-auto bg-white rounded-full p-2 shadow-md border-2 border-cream-300 flex items-center justify-center">
          <!-- SVG แมว -->
        </div>
        <span id="modal-cat-breed" class="inline-block mt-3 px-3 py-1 rounded-full bg-white/80 text-latte-700 text-xs font-semibold border border-cream-300">
          สายพันธุ์
        </span>
        <h4 id="modal-cat-name" class="text-2xl font-bold text-latte-800 mt-1">ชื่อน้องแมว</h4>
      </div>

      <!-- รายละเอียดนิสัยและแถบความขี้อ้อน -->
      <div class="p-6 pt-2 space-y-4">
        <div class="bg-white rounded-2xl p-4 border border-cream-200 space-y-3 text-sm">
          <div class="flex items-start gap-2.5">
            <span class="text-base">✨</span>
            <div>
              <span class="font-semibold text-latte-800">นิสัยส่วนตัว:</span>
              <p id="modal-cat-personality" class="text-latte-600 mt-0.5">รายละเอียดนิสัย</p>
            </div>
          </div>
          <div class="flex items-center gap-2.5">
            <span class="text-base">🐟</span>
            <div>
              <span class="font-semibold text-latte-800">อาหารโปรด:</span>
              <span id="modal-cat-food" class="text-latte-600 ml-1">ปลาแซลมอน</span>
            </div>
          </div>
          <div>
            <div class="flex justify-between items-center mb-1">
              <span class="font-semibold text-latte-800 flex items-center gap-1.5">💖 ระดับความขี้อ้อน</span>
              <span id="modal-cat-affection-text" class="text-xs font-bold text-pastelPink-500">5 / 5</span>
            </div>
            <!-- แถบพลังความขี้อ้อน -->
            <div class="w-full h-3 bg-cream-200 rounded-full overflow-hidden p-0.5">
              <div id="modal-cat-affection-bar" class="h-full bg-gradient-to-r from-pastelPink-400 to-pastelPink-500 rounded-full transition-all duration-500" style="width: 100%"></div>
            </div>
          </div>
        </div>

        <!-- กล่องข้อความโต้ตอบเสียงร้องของน้องแมว -->
        <div id="cat-reaction-box" class="bg-pastelPink-100/80 border border-pastelPink-200 rounded-2xl p-3.5 text-center transition-all">
          <p id="cat-reaction-text" class="text-sm font-medium text-latte-800">
            "เมี๊ยว~ ลองกดปุ่มด้านล่างเพื่อเล่นกับหนูสิ!"
          </p>
        </div>

        <!-- ปุ่ม Interactive ลูบหัว & ให้อาหารทิพย์ -->
        <div class="grid grid-cols-2 gap-3 pt-1">
          <button onclick="interactWithCat('pet')" class="flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-pastelPink-400 hover:bg-pastelPink-500 text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all active:scale-95">
            <span>🤚</span> ลูบหัวน้อง
          </button>
          <button onclick="interactWithCat('treat')" class="flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-latte-600 hover:bg-latte-700 text-white font-semibold text-sm shadow-md hover:shadow-lg transition-all active:scale-95">
            <span>🐟</span> ให้อาหารทิพย์
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- ==================== DRAWER/MODAL 2: ตะกร้าสินค้า (Interactive Cart) ==================== -->
  <div id="cart-drawer" class="fixed inset-0 z-50 hidden justify-end bg-latte-800/40 backdrop-blur-xs">
    <div class="w-full max-w-md bg-cream-50 h-full shadow-2xl border-l border-cream-300 flex flex-col justify-between animate-pop">
      
      <!-- หัวตะกร้า -->
      <div class="p-5 bg-white border-b border-cream-300 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <span class="text-2xl">🛍️</span>
          <div>
            <h4 class="font-bold text-lg text-latte-800">ตะกร้าเครื่องดื่มของคุณ</h4>
            <p class="text-xs text-latte-500">ตรวจสอบรายการและระดับความหวาน</p>
          </div>
        </div>
        <button onclick="toggleCart(false)" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-latte-700 flex items-center justify-center transition-colors">
          ✕
        </button>
      </div>

      <!-- รายการสินค้าในตะกร้า -->
      <div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-3">
        <!-- รายการจะถูก render ที่นี่ -->
      </div>

      <!-- ส่วนสรุปยอดและปุ่มยืนยันการสั่งซื้อ -->
      <div class="p-5 bg-white border-t border-cream-300 space-y-4">
        <div class="space-y-1.5 text-sm">
          <div class="flex justify-between text-latte-600">
            <span>จำนวนแก้วทั้งหมด</span>
            <span id="cart-total-cups" class="font-medium">0 แก้ว</span>
          </div>
          <div class="flex justify-between items-center text-lg font-bold text-latte-800 pt-2 border-t border-cream-200">
            <span>ยอดชำระรวม</span>
            <span id="cart-total-price" class="text-latte-700">0 ฿</span>
          </div>
        </div>

        <button id="checkout-btn" onclick="confirmOrder()" disabled class="w-full py-3.5 rounded-2xl bg-latte-700 hover:bg-latte-800 disabled:bg-cream-300 disabled:text-latte-500 disabled:cursor-not-allowed text-white font-semibold text-base shadow-md transition-all active:scale-98">
          ยืนยันการสั่งซื้อ ✨
        </button>
      </div>

    </div>
  </div>

  <!-- ==================== MODAL 3: ใบเสร็จสรุปออเดอร์ (Order Receipt) ==================== -->
  <div id="receipt-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-latte-800/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-sm rounded-3xl border-2 border-cream-300 shadow-2xl p-6 text-center space-y-5 animate-pop relative overflow-hidden">
      
      <!-- แถบตกแต่งด้านบน -->
      <div class="w-16 h-16 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center text-3xl shadow-inner">
        🎉
      </div>

      <div>
        <h4 class="text-xl font-bold text-latte-800">รับออเดอร์เรียบร้อยแล้ว!</h4>
        <p class="text-xs text-latte-500 mt-0.5">เหมียวเหมียว คาเฟ่ (Meow Meow Cat Cafe)</p>
      </div>

      <!-- ป้ายเลขคิว -->
      <div class="bg-cream-100 border-2 border-dashed border-latte-400 rounded-2xl py-3 px-4">
        <p class="text-xs font-medium text-latte-600">หมายเลขคิวของคุณคือ</p>
        <p id="receipt-queue" class="text-3xl font-extrabold text-latte-800 tracking-wider mt-0.5">#M01</p>
      </div>

      <!-- รายการที่สั่งในใบเสร็จ -->
      <div class="text-left bg-cream-50 rounded-2xl p-3.5 border border-cream-200 max-h-40 overflow-y-auto space-y-2 text-xs">
        <p class="font-bold text-latte-700 border-b border-cream-200 pb-1">สรุปรายการเครื่องดื่ม:</p>
        <div id="receipt-items-list" class="space-y-1.5 text-latte-700">
          <!-- รายการใบเสร็จ -->
        </div>
        <div class="flex justify-between font-bold text-sm text-latte-800 pt-2 border-t border-cream-200">
          <span>ยอดสุทธิ</span>
          <span id="receipt-total">0 ฿</span>
        </div>
      </div>

      <!-- ข้อความขอบคุณจากน้องแมวสุ่ม -->
      <div class="bg-pastelPink-100 rounded-2xl p-3 border border-pastelPink-200 flex items-center gap-3 text-left">
        <div id="receipt-cat-icon" class="w-12 h-12 bg-white rounded-full shrink-0 flex items-center justify-center border border-pastelPink-200">
          <!-- SVG แมว -->
        </div>
        <p id="receipt-cat-thanks" class="text-xs text-latte-800 leading-relaxed font-medium">
          "ขอบคุณที่อุดหนุนนะงับ! รอรับเครื่องดื่มสักครู่น้า เมี๊ยว~"
        </p>
      </div>

      <button onclick="closeReceiptModal()" class="w-full py-3 rounded-2xl bg-latte-700 hover:bg-latte-800 text-white font-semibold text-sm shadow-md transition-all">
        ตกลง / สั่งเพิ่มอีก
      </button>

    </div>
  </div>

  <!-- Toast แจ้งเตือนเมื่อเพิ่มลงตะกร้า -->
  <div id="toast" class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 pointer-events-none opacity-0 transition-all duration-300 translate-y-4">
    <div class="bg-latte-800 text-white px-5 py-2.5 rounded-full shadow-lg text-sm font-medium flex items-center gap-2">
      <span>🧋</span>
      <span id="toast-message">เพิ่มลงตะกร้าแล้ว!</span>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT LOGIC ==================== -->
  <script>
    // ---------------------------------------------------------
    // 1. ข้อมูลน้องแมวประจำร้าน 6 ตัว พร้อมภาพ SVG เฉพาะตัว
    // ---------------------------------------------------------
    const catsData = [
      {
        id: 'chathai',
        name: 'น้องชาไทย',
        breed: 'สก็อตติชโฟลด์ (Scottish Fold)',
        personality: 'ขี้เซา อ่อนโยน ชอบนอนขดตัวเป็นก้อนกลมๆ เหมือนก้อนขนมปัง ยอมให้ลูบพุงได้ไม่อั้น',
        food: 'ขนมแมวเลียรสปลาทูน่า & แซลมอน',
        affection: 5,
        bgColor: 'bg-orange-100/70',
        petReactions: [
          'เมี๊ยววว~ ฟินจังเลย ลูบตรงคางให้อีกหน่อยสิงับ 🧡',
          'ครืดดด... ครืดดด... (เสียงกรนเบาๆ อย่างมีความสุข) 😴',
          'งื้อออ มืออุ่นจัง น้องชาไทยชอบที่สุดเลย!'
        ],
        treatReactions: [
          'งั่มๆๆ! ขนมแมวเลียอร่อยที่สุดในโลกเลย เมี๊ยว! 🐟',
          'ตาเป็นประกาย ✨ ขอบคุณสำหรับของอร่อยนะทาส!',
          'เลียปากแผล็บๆ ขออีกซองได้มั้ยงับ 🥺'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <!-- หูพับสก็อตติชโฟลด์ -->
                <path d="M25,52 Q28,32 48,40" fill="#E07A3F"/>
                <path d="M95,52 Q92,32 72,40" fill="#E07A3F"/>
                <circle cx="60" cy="66" r="38" fill="#F4A261"/>
                <!-- ลายส้ม -->
                <path d="M54,30 L54,40 M60,28 L60,42 M66,30 L66,40" stroke="#D96B27" stroke-width="3" stroke-linecap="round"/>
                <!-- ตากลมโต -->
                <circle cx="45" cy="64" r="6.5" fill="#3D2B1F"/>
                <circle cx="43" cy="62" r="2" fill="#FFF"/>
                <circle cx="75" cy="64" r="6.5" fill="#3D2B1F"/>
                <circle cx="73" cy="62" r="2" fill="#FFF"/>
                <!-- แก้มและปาก -->
                <ellipse cx="36" cy="73" rx="5" ry="3" fill="#FF9AA2" opacity="0.7"/>
                <ellipse cx="84" cy="73" rx="5" ry="3" fill="#FF9AA2" opacity="0.7"/>
                <polygon points="57,72 63,72 60,76" fill="#FF758F"/>
                <path d="M60,76 Q54,82 50,78 M60,76 Q66,82 70,78" fill="none" stroke="#5C3D28" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      },
      {
        id: 'oliang',
        name: 'น้องโอเลี้ยง',
        breed: 'บริติชช็อตแฮร์ (British Shorthair)',
        personality: 'สุขุม มาดนิ่ง แก้มยุ้ยเหมือนซาลาเปา แอบขี้อ้อนเวลาไม่มีคนมอง ชอบนั่งเฝ้าเคาน์เตอร์กาแฟ',
        food: 'อกไก่ต้มฉีกฝอย',
        affection: 4,
        bgColor: 'bg-slate-200/70',
        petReactions: [
          'หง่าว... (ยอมให้ลูบแก้มยุ้ยๆ 5 วินาทีนะ) 🖤',
          'ครืดดด... จริงๆ เราก็ชอบให้ลูบหัวนะ อย่าบอกใครล่ะ',
          'หลับตาพริ้มอย่างสบายใจ 😌'
        ],
        treatReactions: [
          'โอ้โห อกไก่ต้ม! นายท่านพอใจสิ่งนี้มาก 🍗',
          'งั่มๆ อร่อยสมฐานะแมวอ้วนประจำร้าน!',
          'เอาใจไปเลย 10 ดวง เมี๊ยว~'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <polygon points="26,52 32,22 52,40" fill="#4A4E69"/>
                <polygon points="94,52 88,22 68,40" fill="#4A4E69"/>
                <!-- แก้มยุ้ยๆ -->
                <ellipse cx="60" cy="68" rx="41" ry="36" fill="#5C627D"/>
                <!-- ตาสีอำพัน -->
                <circle cx="44" cy="64" r="6.5" fill="#F4A261"/>
                <circle cx="44" cy="64" r="3" fill="#222"/>
                <circle cx="42" cy="62" r="1.5" fill="#FFF"/>
                <circle cx="76" cy="64" r="6.5" fill="#F4A261"/>
                <circle cx="76" cy="64" r="3" fill="#222"/>
                <circle cx="74" cy="62" r="1.5" fill="#FFF"/>
                <polygon points="57,72 63,72 60,76" fill="#3D3447"/>
                <path d="M60,76 Q54,81 50,78 M60,76 Q66,81 70,78" fill="none" stroke="#22223B" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      },
      {
        id: 'mochi',
        name: 'น้องโมจิ',
        breed: 'มันช์กิ้น (Munchkin)',
        personality: 'ขาสั้นดุ๊กดิ๊ก ร่าเริง พลังงานล้นเหลือ ชอบวิ่งไล่ไม้ตกแมวและกระโดดดึ๋งๆ ต้อนรับลูกค้า',
        food: 'ปลาดิบฟรีซดรายกรุบกรอบ',
        affection: 5,
        bgColor: 'bg-pink-100/70',
        petReactions: [
          'เมี๊ยวๆ! เล่นกันๆ วิ่งไล่จับกันมั้ยงับ! 🐾',
          'ดีใจจนหางส่ายดุ๊กดิ๊กเลย 💖',
          'งื้ออ ลูบหัวแล้วมีพลังวิ่งต่ออีก 3 รอบ!'
        ],
        treatReactions: [
          'กร้วมๆๆ! ฟรีซดรายกรอบอร่อยสุดยอด! ✨',
          'กระโดดสองขาดีใจ! ขอบคุณนะงับ เมี๊ยว!',
          'ขออีกชิ้นได้มั้ย สัญญาว่าจะไม่ซน (5 นาที) 😸'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <polygon points="28,52 34,20 54,40" fill="#F2E9E4"/>
                <polygon points="33,48 36,27 49,40" fill="#FFCCD5"/>
                <polygon points="92,52 86,20 66,40" fill="#D4A373"/>
                <polygon points="87,48 84,27 71,40" fill="#FFCCD5"/>
                <circle cx="60" cy="66" r="37" fill="#FFF8F0"/>
                <!-- แต้มสีน้ำตาลอ่อนข้างตา -->
                <circle cx="76" cy="60" r="14" fill="#E6CCB2"/>
                <circle cx="45" cy="64" r="6" fill="#4A3525"/>
                <circle cx="43" cy="62" r="2" fill="#FFF"/>
                <circle cx="75" cy="64" r="6" fill="#4A3525"/>
                <circle cx="73" cy="62" r="2" fill="#FFF"/>
                <ellipse cx="36" cy="73" rx="5" ry="3" fill="#FFCCD5"/>
                <ellipse cx="84" cy="73" rx="5" ry="3" fill="#FFCCD5"/>
                <polygon points="57,72 63,72 60,76" fill="#FF758F"/>
                <path d="M60,76 Q54,82 50,78 M60,76 Q66,82 70,78" fill="none" stroke="#5C3D28" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      },
      {
        id: 'kathi',
        name: 'น้องกะทิ',
        breed: 'ขาวมณี (Khao Manee)',
        personality: 'เจ้าหญิงขนขาวนุ่มฟู ตาสองสีสุดมีเสน่ห์ เรียบร้อย อ่อนหวาน ชอบนั่งตักลูกค้าที่แต่งตัวโทนสีอ่อน',
        food: 'กุ้งต้มสุกตัวโตๆ',
        affection: 5,
        bgColor: 'bg-sky-100/60',
        petReactions: [
          'เมี๊ยว~ มือเบามากเลยค่ะ น้องกะทิชอบจัง 🤍',
          'ขออนุญาตปีนขึ้นไปนั่งตักนะคะ ครืดดด...',
          'ยิ้มตาหยีให้เลย น่ารักที่สุด! ✨'
        ],
        treatReactions: [
          'ว้าว กุ้งต้มของโปรด! อร่อยละมุนลิ้นมากค่ะ 🦐',
          'ขอบคุณนะคะ ขอให้วันนี้เป็นวันที่สดใสเหมือนขนของหนูนะ!',
          'งั่มๆ มีความสุขที่สุดเลย เมี๊ยว~'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <polygon points="28,52 34,20 54,40" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                <polygon points="33,48 36,27 49,40" fill="#FFCCD5"/>
                <polygon points="92,52 86,20 66,40" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                <polygon points="87,48 84,27 71,40" fill="#FFCCD5"/>
                <circle cx="60" cy="66" r="37" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                <!-- ตาสองสี (ฟ้า & เหลืองอำพัน) -->
                <circle cx="45" cy="64" r="6" fill="#38BDF8"/>
                <circle cx="45" cy="64" r="2.5" fill="#1E293B"/>
                <circle cx="43" cy="62" r="1.5" fill="#FFF"/>
                <circle cx="75" cy="64" r="6" fill="#FBBF24"/>
                <circle cx="75" cy="64" r="2.5" fill="#1E293B"/>
                <circle cx="73" cy="62" r="1.5" fill="#FFF"/>
                <ellipse cx="36" cy="73" rx="5" ry="3" fill="#FFCCD5" opacity="0.8"/>
                <ellipse cx="84" cy="73" rx="5" ry="3" fill="#FFCCD5" opacity="0.8"/>
                <polygon points="57,72 63,72 60,76" fill="#FF8FA3"/>
                <path d="M60,76 Q54,82 50,78 M60,76 Q66,82 70,78" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      },
      {
        id: 'caramel',
        name: 'น้องคาราเมล',
        breed: 'อเมริกันช็อตแฮร์ (American Shorthair)',
        personality: 'ขี้เล่น ฉลาดแสนรู้ ลายสลิดสวยคม ชอบแอบมองเวลาลูกค้าดื่มกาแฟและชอบให้เกาหลังหู',
        food: 'ปลาทูนึ่งหอมๆ',
        affection: 4,
        bgColor: 'bg-amber-100/70',
        petReactions: [
          'อ๊าาา ตรงหลังหูนั่นแหละ จุดฟินเลย เมี๊ยว! 🤎',
          'เอียงหัวซบมือเบาๆ อย่างออดอ้อน',
          'ครืดดด... ลูบอีกนิดนะ กำลังเคลิ้มเลย'
        ],
        treatReactions: [
          'กลิ่นปลาทูหอมเตะจมูก! งั่มๆๆ อร่อยมาก! 🐟',
          'ขอบคุณสำหรับขนมนะ เดี๋ยวจะโชว์ท่าขอมือให้ดู!',
          'แผล็บๆ อิ่มแปล้เลยงับ 😸'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <polygon points="28,52 34,20 54,40" fill="#B08968"/>
                <polygon points="92,52 86,20 66,40" fill="#B08968"/>
                <circle cx="60" cy="66" r="37" fill="#DDB892"/>
                <!-- ลายสลิดตัว M บนหน้าผาก -->
                <path d="M48,42 L53,35 L60,41 L67,35 L72,42" fill="none" stroke="#7F5539" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <!-- ลายข้างแก้ม -->
                <path d="M26,64 L35,66 M26,71 L35,71 M94,64 L85,66 M94,71 L85,71" stroke="#7F5539" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="45" cy="64" r="6" fill="#4A3525"/>
                <circle cx="43" cy="62" r="2" fill="#FFF"/>
                <circle cx="75" cy="64" r="6" fill="#4A3525"/>
                <circle cx="73" cy="62" r="2" fill="#FFF"/>
                <polygon points="57,72 63,72 60,76" fill="#B56576"/>
                <path d="M60,76 Q54,82 50,78 M60,76 Q66,82 70,78" fill="none" stroke="#5C3D28" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      },
      {
        id: 'matcha',
        name: 'น้องมัทฉะ',
        breed: 'แร็กดอลล์ (Ragdoll)',
        personality: 'ตุ๊กตาขนฟูตัวนุ่มนิ่ม อุ้มง่าย ตัวอ่อนปวกเปียกเมื่ออยู่ในอ้อมกอด ตาสีฟ้าใสเหมือนน้ำทะเล',
        food: 'ซุปครีมไก่และฟักทอง',
        affection: 5,
        bgColor: 'bg-emerald-100/60',
        petReactions: [
          'เมี๊ยวว~ ตัวเหลวเป็นก้อนโมจิแล้วงับ 🩵',
          'กอดนุ่มๆ แบบนี้ชอบที่สุดเลย ครืดดด...',
          'กะพริบตาช้าๆ ส่งความรักให้ทาส ✨'
        ],
        treatReactions: [
          'ซุปครีมละมุนมากเลยงับ อร่อยจนขนฟู! 🥣',
          'ขอบคุณนะงับ มามะ กอดทีนึงเป็นการตอบแทน!',
          'งั่มๆ มีความสุขจังเลย เมี๊ยว~'
        ],
        svg: `<svg viewBox="0 0 120 120" class="w-full h-full">
                <!-- หูสีน้ำตาลเข้ม -->
                <polygon points="26,52 32,20 53,40" fill="#6F4E37"/>
                <polygon points="94,52 88,20 67,40" fill="#6F4E37"/>
                <!-- ขนฟูรอบหน้า -->
                <circle cx="60" cy="67" r="39" fill="#FAF0E6"/>
                <!-- หน้ากากสีน้ำตาลอ่อน -->
                <ellipse cx="60" cy="68" rx="26" ry="22" fill="#D5BDAF" opacity="0.6"/>
                <!-- ตาสีฟ้าสดใส -->
                <circle cx="45" cy="64" r="6.5" fill="#0EA5E9"/>
                <circle cx="45" cy="64" r="2.8" fill="#1E293B"/>
                <circle cx="43" cy="62" r="1.8" fill="#FFF"/>
                <circle cx="75" cy="64" r="6.5" fill="#0EA5E9"/>
                <circle cx="75" cy="64" r="2.8" fill="#1E293B"/>
                <circle cx="73" cy="62" r="1.8" fill="#FFF"/>
                <ellipse cx="35" cy="73" rx="5" ry="3" fill="#FFCCD5" opacity="0.8"/>
                <ellipse cx="85" cy="73" rx="5" ry="3" fill="#FFCCD5" opacity="0.8"/>
                <polygon points="57,72 63,72 60,76" fill="#FF8FA3"/>
                <path d="M60,76 Q54,82 50,78 M60,76 Q66,82 70,78" fill="none" stroke="#5C3D28" stroke-width="2" stroke-linecap="round"/>
              </svg>`
      }
    ];

    // ---------------------------------------------------------
    // 2. ข้อมูลเมนูเครื่องดื่ม 6 รายการ
    // ---------------------------------------------------------
    const drinksData = [
      {
        id: 'thai-tea',
        name: 'ชาไทยเย็นสูตรเหมียว',
        price: 65,
        desc: 'ชาไทยแท้ชงสด หอมเข้มข้น ผสมนมสดเนื้อละมุน สีส้มสดใสเหมือนน้องชาไทย',
        badge: 'ขายดีอันดับ 1',
        color: 'bg-orange-100',
        emoji: '🧋'
      },
      {
        id: 'honey-americano',
        name: 'อเมริกาโน่น้ำผึ้งมะนาว',
        price: 75,
        desc: 'เมล็ดกาแฟคั่วกลางหอมกรุ่น ตัดรสด้วยน้ำผึ้งดอกไม้ป่าและมะนาวสด สดชื่นตื่นเต็มตา',
        badge: 'สดชื่นแนะนำ',
        color: 'bg-amber-100',
        emoji: '🍋'
      },
      {
        id: 'matcha-latte',
        name: 'มัทฉะลาเต้อุ้งเท้าแมว',
        price: 85,
        desc: 'ผงมัทฉะแท้จากอุจิ ตีกับนมสดเนียนนุ่ม กลมกล่อม ไม่ขมฝาด หอมกลิ่นชาเขียวแท้',
        badge: 'พรีเมียม',
        color: 'bg-emerald-100',
        emoji: '🍵'
      },
      {
        id: 'caramel-macchiato',
        name: 'คาราเมลมัคคิอาโต้',
        price: 85,
        desc: 'เอสเพรสโซช็อตเข้มข้น ราดบนฟองนมนุ่มฟูและซอสคาราเมลโฮมเมดหอมหวาน',
        badge: 'ยอดนิยม',
        color: 'bg-yellow-100',
        emoji: '☕'
      },
      {
        id: 'strawberry-milk',
        name: 'นมสดสตรอว์เบอร์รีเกาหลี',
        price: 80,
        desc: 'ซอสสตรอว์เบอร์รีเนื้อฉ่ำกวนเอง ท็อปด้วยนมสดเย็นเจี๊ยบ หวานอมเปรี้ยวละมุนใจ',
        badge: 'ไร้คาเฟอีน',
        color: 'bg-pink-100',
        emoji: '🍓'
      },
      {
        id: 'iced-cocoa',
        name: 'โกโก้เย็นเข้มข้นพรีเมียม',
        price: 70,
        desc: 'โกโก้แท้ 100% ชงเข้มข้นถึงใจ หวานมันกำลังดี เอาใจสายช็อกโกแลตเลิฟเวอร์',
        badge: 'เข้มข้น',
        color: 'bg-stone-200',
        emoji: '🍫'
      }
    ];

    const sweetnessOptions = [
      { label: 'หวานปกติ 100%', short: '100%' },
      { label: 'หวานน้อย 50%', short: '50%' },
      { label: 'ไม่หวาน 0%', short: '0%' }
    ];

    // State สำหรับเก็บค่าความหวานที่เลือกในแต่ละการ์ด และตะกร้าสินค้า
    let selectedSweetness = {};
    drinksData.forEach(d => selectedSweetness[d.id] = 'หวานปกติ 100%');

    let cart = []; // โครงสร้าง: { key, id, name, price, sweetness, qty, emoji }
    let currentModalCat = null;
    let queueCounter = 1;

    // ---------------------------------------------------------
    // 3. ระบบเสียงสังเคราะห์น่ารักๆ ด้วย Tone.js (ไม่ต้องใช้ไฟล์เสียงภายนอก)
    // ---------------------------------------------------------
    async function playCatSound(type) {
      try {
        await Tone.start();
        const synth = new Tone.Synth({
          oscillator: { type: 'triangle' },
          envelope: { attack: 0.08, decay: 0.2, sustain: 0.1, release: 0.3 }
        }).toDestination();
        synth.volume.value = -8;

        const now = Tone.now();
        if (type === 'pet') {
          // เสียง "เมี๊ยว~" สูงขึ้นแล้วลง
          synth.triggerAttack('E5', now);
          synth.frequency.exponentialRampToValueAtTime(880, now + 0.15);
          synth.frequency.exponentialRampToValueAtTime(520, now + 0.4);
          synth.triggerRelease(now + 0.42);
        } else if (type === 'treat') {
          // เสียงกรุ๊งกริ๊งดีใจ
          synth.triggerAttackRelease('C5', '16n', now);
          synth.triggerAttackRelease('E5', '16n', now + 0.08);
          synth.triggerAttackRelease('G5', '8n', now + 0.16);
        } else if (type === 'add') {
          // เสียงป๊อปตอนเพิ่มลงตะกร้า
          synth.triggerAttackRelease('G5', '32n', now);
        }
      } catch (e) {
        // กรณีเบราว์เซอร์บล็อกเสียงอัตโนมัติ ให้ทำงานต่อได้ไม่สะดุด
      }
    }

    // ---------------------------------------------------------
    // 4. Render การ์ดน้องแมวและเมนูเครื่องดื่ม
    // ---------------------------------------------------------
    function renderCats() {
      const grid = document.getElementById('cats-grid');
      grid.innerHTML = catsData.map(cat => `
        <div class="bg-white rounded-3xl border border-cream-300 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col justify-between group">
          <div>
            <!-- ส่วนภาพน้องแมว -->
            <div class="${cat.bgColor} pt-6 pb-4 px-6 flex flex-col items-center relative">
              <div class="w-28 h-28 bg-white rounded-full p-2 shadow-sm border border-cream-300 group-hover:scale-105 transition-transform duration-300">
                ${cat.svg}
              </div>
              <span class="mt-3 px-3 py-0.5 rounded-full bg-white/90 text-latte-700 text-xs font-medium border border-cream-200">
                ${cat.breed.split(' ')[0]}
              </span>
            </div>

            <!-- ชื่อและคำโปรยสั้นๆ -->
            <div class="p-5 pb-3 text-center">
              <h4 class="text-xl font-bold text-latte-800">${cat.name}</h4>
              <p class="text-xs text-latte-500 mt-0.5">${cat.breed}</p>
              <p class="text-sm text-latte-600 mt-3 line-clamp-2 leading-relaxed">
                "${cat.personality}"
              </p>
            </div>
          </div>

          <!-- ปุ่มดูข้อมูลน้องแมว -->
          <div class="p-5 pt-2">
            <button onclick="openCatModal('${cat.id}')" class="w-full py-2.5 px-4 rounded-2xl bg-cream-100 hover:bg-pastelPink-400 text-latte-800 hover:text-white border border-cream-300 hover:border-pastelPink-400 font-semibold text-sm transition-all flex items-center justify-center gap-2 active:scale-95">
              <span>🐾</span> ดูข้อมูลน้องแมว
            </button>
          </div>
        </div>
      `).join('');
    }

    function renderDrinks() {
      const grid = document.getElementById('drinks-grid');
      grid.innerHTML = drinksData.map(drink => {
        const currentSweet = selectedSweetness[drink.id];
        return `
          <div class="bg-white rounded-3xl border border-cream-300 shadow-sm hover:shadow-md transition-all p-5 flex flex-col justify-between gap-4">
            <div>
              <!-- ส่วนหัวการ์ดเมนู -->
              <div class="flex items-start justify-between gap-3">
                <div class="w-14 h-14 ${drink.color} rounded-2xl flex items-center justify-center text-3xl shrink-0 border border-cream-200">
                  ${drink.emoji}
                </div>
                <div class="flex-1">
                  <span class="inline-block px-2.5 py-0.5 rounded-full bg-cream-100 text-latte-600 text-[11px] font-semibold border border-cream-200 mb-1">
                    ${drink.badge}
                  </span>
                  <h4 class="text-lg font-bold text-latte-800 leading-snug">${drink.name}</h4>
                </div>
                <div class="text-right">
                  <span class="text-lg font-extrabold text-latte-700">${drink.price} ฿</span>
                </div>
              </div>

              <!-- คำอธิบายเมนู -->
              <p class="text-xs sm:text-sm text-latte-600 mt-3 leading-relaxed">
                ${drink.desc}
              </p>

              <!-- ตัวเลือกระดับความหวาน -->
              <div class="mt-4">
                <label class="block text-xs font-semibold text-latte-700 mb-1.5">เลือกระดับความหวาน:</label>
                <div class="grid grid-cols-3 gap-1.5 bg-cream-100 p-1 rounded-xl border border-cream-200">
                  ${sweetnessOptions.map(opt => {
                    const isSelected = currentSweet === opt.label;
                    return `
                      <button type="button" 
                        onclick="selectSweetness('${drink.id}', '${opt.label}')"
                        class="py-1.5 px-1 rounded-lg text-[11px] sm:text-xs font-medium transition-all ${
                          isSelected 
                            ? 'bg-latte-700 text-white shadow-xs' 
                            : 'text-latte-600 hover:bg-cream-200'
                        }">
                        ${opt.short}
                      </button>
                    `;
                  }).join('')}
                </div>
                <p class="text-[11px] text-latte-500 mt-1 text-right">ที่เลือก: <span class="font-medium text-latte-700">${currentSweet}</span></p>
              </div>
            </div>

            <!-- ปุ่มเพิ่มลงตะกร้า -->
            <button onclick="addToCart('${drink.id}')" class="w-full py-3 px-4 rounded-2xl bg-latte-600 hover:bg-latte-700 text-white font-semibold text-sm shadow-sm hover:shadow transition-all flex items-center justify-center gap-2 active:scale-95">
              <span>+</span> เพิ่มลงตะกร้า (${drink.price} ฿)
            </button>
          </div>
        `;
      }).join('');
    }

    // ---------------------------------------------------------
    // 5. การสลับแท็บ (Tab Switching)
    // ---------------------------------------------------------
    function switchTab(tab) {
      const catsSec = document.getElementById('cats-section');
      const drinksSec = document.getElementById('drinks-section');
      const divider = document.getElementById('section-divider');

      // อัปเดตสไตล์ปุ่ม
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-white', 'text-latte-800', 'shadow-sm');
        btn.classList.add('text-latte-600');
      });
      const activeBtn = document.getElementById(`tab-${tab}`);
      activeBtn.classList.add('bg-white', 'text-latte-800', 'shadow-sm');
      activeBtn.classList.remove('text-latte-600');

      // แสดง/ซ่อนหมวดหมู่
      if (tab === 'all') {
        catsSec.classList.remove('hidden');
        drinksSec.classList.remove('hidden');
        divider.classList.remove('hidden');
      } else if (tab === 'cats') {
        catsSec.classList.remove('hidden');
        drinksSec.classList.add('hidden');
        divider.classList.add('hidden');
        catsSec.scrollIntoView({ behavior: 'smooth' });
      } else if (tab === 'drinks') {
        catsSec.classList.add('hidden');
        drinksSec.classList.remove('hidden');
        divider.classList.add('hidden');
        drinksSec.scrollIntoView({ behavior: 'smooth' });
      }
    }

    // ---------------------------------------------------------
    // 6. ระบบ Modal น้องแมว & เอฟเฟกต์หัวใจลอย
    // ---------------------------------------------------------
    function openCatModal(catId) {
      const cat = catsData.find(c => c.id === catId);
      if (!cat) return;
      currentModalCat = cat;

      // เติมข้อมูลลงใน Modal
      const banner = document.getElementById('modal-cat-banner');
      banner.className = `pt-8 pb-6 px-6 text-center relative ${cat.bgColor}`;
      
      document.getElementById('modal-cat-avatar').innerHTML = cat.svg;
      document.getElementById('modal-cat-breed').textContent = cat.breed;
      document.getElementById('modal-cat-name').textContent = cat.name;
      document.getElementById('modal-cat-personality').textContent = cat.personality;
      document.getElementById('modal-cat-food').textContent = cat.food;
      
      // แถบความขี้อ้อน
      document.getElementById('modal-cat-affection-text').textContent = `${cat.affection} / 5 ดาว`;
      document.getElementById('modal-cat-affection-bar').style.width = `${(cat.affection / 5) * 100}%`;

      // รีเซ็ตข้อความโต้ตอบ
      document.getElementById('cat-reaction-text').textContent = `"เมี๊ยว~ สวัสดีงับ หนูชื่อ${cat.name} ลองกดปุ่มด้านล่างเพื่อเล่นกับหนูสิ!"`;

      const modal = document.getElementById('cat-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeCatModal() {
      const modal = document.getElementById('cat-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      currentModalCat = null;
    }

    function interactWithCat(action) {
      if (!currentModalCat) return;

      playCatSound(action);

      // สุ่มข้อความโต้ตอบน่ารักๆ
      const list = action === 'pet' ? currentModalCat.petReactions : currentModalCat.treatReactions;
      const randomMsg = list[Math.floor(Math.random() * list.length)];
      
      const reactionBox = document.getElementById('cat-reaction-box');
      const reactionText = document.getElementById('cat-reaction-text');
      reactionText.textContent = `"${randomMsg}"`;
      
      // เอฟเฟกต์กระตุกเบาๆ ที่กล่องข้อความ
      reactionBox.classList.remove('scale-95');
      void reactionBox.offsetWidth; // trigger reflow
      reactionBox.classList.add('scale-100');

      // สร้างเอฟเฟกต์หัวใจลอยรอบๆ รูปแมว
      spawnFloatingHearts(action === 'pet' ? ['💖', '💕', '🐾'] : ['🐟', '🧡', '✨']);
    }

    function spawnFloatingHearts(icons) {
      const container = document.getElementById('modal-cat-content');
      for (let i = 0; i < 6; i++) {
        const heart = document.createElement('div');
        heart.className = 'floating-heart text-2xl select-none';
        heart.textContent = icons[Math.floor(Math.random() * icons.length)];
        
        // สุ่มตำแหน่งรอบๆ ส่วนบนของ Modal
        const randomX = 25 + Math.random() * 50; // 25% - 75%
        const randomY = 20 + Math.random() * 20; // 20% - 40%
        heart.style.left = `${randomX}%`;
        heart.style.top = `${randomY}%`;
        heart.style.animationDelay = `${i * 0.08}s`;

        container.appendChild(heart);
        setTimeout(() => heart.remove(), 1400);
      }
    }

    // ---------------------------------------------------------
    // 7. ระบบเลือกความหวาน & ตะกร้าสินค้า (Interactive Cart)
    // ---------------------------------------------------------
    function selectSweetness(drinkId, sweetnessLabel) {
      selectedSweetness[drinkId] = sweetnessLabel;
      renderDrinks();
    }

    function addToCart(drinkId) {
      const drink = drinksData.find(d => d.id === drinkId);
      if (!drink) return;

      const sweetness = selectedSweetness[drinkId];
      const itemKey = `${drink.id}-${sweetness}`;

      const existingItem = cart.find(item => item.key === itemKey);
      if (existingItem) {
        existingItem.qty += 1;
      } else {
        cart.push({
          key: itemKey,
          id: drink.id,
          name: drink.name,
          price: drink.price,
          sweetness: sweetness,
          qty: 1,
          emoji: drink.emoji
        });
      }

      playCatSound('add');
      updateCartUI();
      showToast(`เพิ่ม "${drink.name}" (${sweetness}) ลงตะกร้าแล้ว!`);
    }

    function changeCartQty(itemKey, delta) {
      const itemIndex = cart.findIndex(item => item.key === itemKey);
      if (itemIndex === -1) return;

      cart[itemIndex].qty += delta;
      if (cart[itemIndex].qty <= 0) {
        cart.splice(itemIndex, 1);
      }
      updateCartUI();
    }

    function removeFromCart(itemKey) {
      cart = cart.filter(item => item.key !== itemKey);
      updateCartUI();
    }

    function updateCartUI() {
      const badge = document.getElementById('cart-badge');
      const container = document.getElementById('cart-items-container');
      const totalCupsEl = document.getElementById('cart-total-cups');
      const totalPriceEl = document.getElementById('cart-total-price');
      const checkoutBtn = document.getElementById('checkout-btn');

      const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
      const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

      badge.textContent = totalQty;
      totalCupsEl.textContent = `${totalQty} แก้ว`;
      totalPriceEl.textContent = `${totalPrice} ฿`;
      checkoutBtn.disabled = cart.length === 0;

      if (cart.length === 0) {
        container.innerHTML = `
          <div class="h-full flex flex-col items-center justify-center text-center py-12 text-latte-500 space-y-3">
            <div class="text-5xl opacity-60">🐾</div>
            <p class="font-medium text-latte-700">ยังไม่มีเครื่องดื่มในตะกร้าเลย</p>
            <p class="text-xs max-w-xs">เลือกเมนูเครื่องดื่มแสนอร่อยและระดับความหวานที่ชอบจากหน้าร้านได้เลยครับ</p>
          </div>
        `;
        return;
      }

      container.innerHTML = cart.map(item => `
        <div class="bg-white rounded-2xl p-3.5 border border-cream-300 shadow-xs flex items-center justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-xl bg-cream-100 flex items-center justify-center text-2xl shrink-0">
              ${item.emoji}
            </div>
            <div class="min-w-0">
              <h5 class="font-bold text-sm text-latte-800 truncate">${item.name}</h5>
              <span class="inline-block text-[11px] px-2 py-0.5 rounded-md bg-cream-100 text-latte-600 mt-0.5">
                ${item.sweetness}
              </span>
              <p class="text-xs font-bold text-latte-700 mt-1">${item.price * item.qty} ฿ <span class="font-normal text-latte-400">(${item.price} ฿/แก้ว)</span></p>
            </div>
          </div>

          <!-- ปุ่มปรับจำนวนและลบ -->
          <div class="flex flex-col items-end gap-2 shrink-0">
            <button onclick="removeFromCart('${item.key}')" class="text-xs text-latte-400 hover:text-red-500 transition-colors" title="ลบรายการ">
              ลบ
            </button>
            <div class="flex items-center gap-1.5 bg-cream-100 rounded-xl p-1 border border-cream-200">
              <button onclick="changeCartQty('${item.key}', -1)" class="w-6 h-6 rounded-lg bg-white hover:bg-cream-200 text-latte-800 font-bold text-xs flex items-center justify-center shadow-2xs">
                -
              </button>
              <span class="w-5 text-center text-xs font-bold text-latte-800">${item.qty}</span>
              <button onclick="changeCartQty('${item.key}', 1)" class="w-6 h-6 rounded-lg bg-latte-600 hover:bg-latte-700 text-white font-bold text-xs flex items-center justify-center shadow-2xs">
                +
              </button>
            </div>
          </div>
        </div>
      `).join('');
    }

    function toggleCart(show) {
      const drawer = document.getElementById('cart-drawer');
      if (show) {
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
      } else {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
      }
    }

    // ---------------------------------------------------------
    // 8. ยืนยันการสั่งซื้อ & แสดงใบเสร็จน่ารักๆ
    // ---------------------------------------------------------
    function confirmOrder() {
      if (cart.length === 0) return;

      playCatSound('treat');

      // สร้างเลขคิว
      const queueStr = `#M${String(queueCounter).padStart(2, '0')}`;
      queueCounter++;
      document.getElementById('receipt-queue').textContent = queueStr;

      // สรุปรายการในใบเสร็จ
      const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
      document.getElementById('receipt-items-list').innerHTML = cart.map(item => `
        <div class="flex justify-between items-start gap-2">
          <span>${item.name} (${item.sweetness}) x${item.qty}</span>
          <span class="font-semibold shrink-0">${item.price * item.qty} ฿</span>
        </div>
      `).join('');
      document.getElementById('receipt-total').textContent = `${totalPrice} ฿`;

      // สุ่มน้องแมวมากล่าวขอบคุณ
      const randomCat = catsData[Math.floor(Math.random() * catsData.length)];
      document.getElementById('receipt-cat-icon').innerHTML = randomCat.svg;
      document.getElementById('receipt-cat-thanks').textContent = 
        `"${randomCat.name}ขอขอบคุณที่อุดหนุนนะงับ! นั่งเล่นกับพวกเรารอเครื่องดื่มสักครู่น้า เมี๊ยว~"`;

      // ปิดตะกร้า เคลียร์รายการ และเปิดใบเสร็จ
      toggleCart(false);
      cart = [];
      updateCartUI();

      const receiptModal = document.getElementById('receipt-modal');
      receiptModal.classList.remove('hidden');
      receiptModal.classList.add('flex');
    }

    function closeReceiptModal() {
      const receiptModal = document.getElementById('receipt-modal');
      receiptModal.classList.add('hidden');
      receiptModal.classList.remove('flex');
    }

    // ---------------------------------------------------------
    // 9. ระบบแจ้งเตือน Toast
    // ---------------------------------------------------------
    let toastTimeout;
    function showToast(msg) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-message').textContent = msg;
      
      toast.classList.remove('opacity-0', 'translate-y-4');
      toast.classList.add('opacity-100', 'translate-y-0');

      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-4');
        toast.classList.remove('opacity-100', 'translate-y-0');
      }, 2200);
    }

    // ปิด Modal เมื่อคลิกพื้นหลังด้านนอก
    document.getElementById('cat-modal').addEventListener('click', (e) => {
      if (e.target.id === 'cat-modal') closeCatModal();
    });
    document.getElementById('cart-drawer').addEventListener('click', (e) => {
      if (e.target.id === 'cart-drawer') toggleCart(false);
    });

    // เริ่มต้นแสดงผลเมื่อโหลดหน้าเว็บ
    window.addEventListener('DOMContentLoaded', () => {
      renderCats();
      renderDrinks();
      updateCartUI();
    });
  </script>
</body>
</html>