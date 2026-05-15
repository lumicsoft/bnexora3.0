<nav class="max-w-7xl mx-auto px-6 py-8 flex justify-between items-center relative z-[100]">
    <div class="flex items-center gap-4 cursor-pointer group" onclick="location.href='index.php'">
        <!-- Container size increased from w-14 to w-20 for a bigger look -->
        <div class="relative w-20 h-20 flex items-center justify-center">
            <div class="absolute inset-0 bg-cyan-500/20 blur-2xl group-hover:bg-cyan-500/40 transition-all"></div>
            <!-- Rotating border follows the bigger container -->
            <div class="absolute inset-0 border border-white/20 rounded-full group-hover:rotate-180 transition-all duration-1000"></div>
            
            <!-- Logo Image: Padding removed (p-0) and size maximized -->
            <div class="z-10 transform group-hover:scale-110 transition-transform duration-500 w-full h-full p-0 flex items-center justify-center">
                <img src="logo/logo1.png" 
                     alt="Silver Falcon" 
                     class="w-full h-full object-contain drop-shadow-[0_0_12px_rgba(255,255,255,0.7)]">
            </div>
        </div>
        
        <div class="flex flex-col">
            <span class="text-2xl font-black orbitron tracking-tighter uppercase italic leading-none text-white">
                Silver <span class="bg-gradient-to-r from-cyan-400 via-white to-blue-500 bg-clip-text text-transparent animate-pulse">Falcon</span>
            </span>
            <span class="text-[9px] text-cyan-400 tracking-[0.4em] font-bold uppercase mt-1">Web3 Protocol</span>
        </div>
    </div>

    <div class="hidden lg:flex bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl px-6 py-2 gap-8 text-[11px] font-bold uppercase tracking-widest items-center shadow-2xl">
        <a href="index.php" class="nav-link-home text-gray-400 hover:text-white transition">Home</a>
        <a href="about.php" class="nav-link-home text-gray-400 hover:text-white transition">About</a>
      
        <div class="h-4 w-[1px] bg-white/10 mx-2"></div>
        
        <button onclick="handleLogin()" class="nav-link-home text-white hover:text-cyan-400 transition">
            Login
        </button>
        <a href="register.php" class="text-cyan-400 hover:text-white transition px-4 py-2 bg-cyan-500/10 rounded-lg border border-cyan-500/20">Register</a>
    </div>

    <div class="flex items-center gap-4">
        <button id="connect-btn" onclick="handleLogin()" class="new-cyber-btn-home">
            <span>Connect Wallet</span>
        </button>
        
        <button id="menu-btn" class="lg:hidden text-gray-400 hover:text-cyan-400 p-2 bg-white/5 rounded-lg border border-white/10">
            <i data-lucide="menu" id="menu-icon" class="w-6 h-6"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden absolute top-full left-0 w-full bg-black/95 backdrop-blur-3xl border-b border-white/10 mt-2 p-8 flex flex-col gap-6 text-center text-xs font-bold uppercase tracking-[0.2em] lg:hidden z-[100] rounded-b-3xl shadow-2xl">
        <a href="index.php" class="text-gray-300 hover:text-cyan-400 py-2">Home</a>
        <a href="about.php" class="text-gray-300 hover:text-cyan-400 py-2">About</a>
        
        <div class="h-[1px] w-full bg-white/5"></div>
        
        <div class="grid grid-cols-2 gap-4">
            <button onclick="handleLogin()" class="py-4 border border-white/10 rounded-xl text-gray-400 uppercase tracking-widest hover:bg-white/5">
                Login
            </button>
            <a href="register.php" class="py-4 bg-cyan-500/20 border border-cyan-500/40 rounded-xl text-cyan-400 flex items-center justify-center tracking-widest">
                Register
            </a>
        </div>
    </div>

    <style>
        .nav-link-home { position: relative; transition: 0.3s; }
        .nav-link-home:after { content: ''; position: absolute; width: 0; height: 1px; bottom: -4px; left: 0; background: #22d3ee; transition: 0.3s; }
        .nav-link-home:hover:after { width: 100%; }
        
        .new-cyber-btn-home { 
            background: white; 
            color: black; 
            font-weight: 900; 
            font-family: 'Orbitron'; 
            padding: 10px 24px; 
            border-radius: 8px; 
            clip-path: polygon(10% 0, 100% 0, 90% 100%, 0 100%); 
            transition: 0.3s; 
            border: none; 
            cursor: pointer; 
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
        }
        .new-cyber-btn-home:hover { 
            transform: scale(1.05); 
            box-shadow: 0 0 20px rgba(255,255,255,0.4); 
        }
    </style>
</nav>