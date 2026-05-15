<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silver Falcon </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-[#050505] text-white">

    <canvas id="bg-canvas"></canvas>

    <div id="header-placeholder"></div>

    <header class="max-w-7xl mx-auto px-6 pt-32 pb-20 text-center relative z-10">
        <div class="inline-flex items-center gap-3 px-5 py-2 glass rounded-full text-[10px] font-black tracking-[0.3em] text-cyan-400 border-cyan-500/30 mb-10 uppercase animate-pulse">
            <span class="w-2 h-2 rounded-full bg-cyan-400 shadow-[0_0_10px_#22d3ee]"></span>
            Silver Falcon BSC Mainnet Live
        </div>
        
        <h1 class="text-6xl md:text-[100px] font-black orbitron leading-[0.9] mb-8 tracking-tighter italic">
            SILVER <span class="bg-gradient-to-r from-white via-cyan-400 to-blue-600 bg-clip-text text-transparent">FALCON</span> <br> 
            <span class="text-3xl md:text-5xl tracking-[0.2em] not-italic font-light text-white/50">WEB3 PROTOCOL</span>
        </h1>

        <p class="text-gray-400 text-lg md:text-xl max-w-3xl mx-auto mb-12 leading-relaxed font-medium">
            Experience the next generation of decentralized finance. High-performance auto-compounding on BNB Chain with up to <span class="text-white font-bold">500% Capping</span> and <span class="text-cyan-400 font-bold text-gradient">1% Daily ROI.</span>
        </p>

        <div class="flex flex-wrap justify-center gap-6">
            <button onclick="handleLogin()" class="new-cyber-btn-home !text-xl !py-5 !px-14">
                <span>Start Earning</span>
            </button>
            <button class="px-10 py-5 rounded-xl border border-white/10 hover:bg-white/5 font-bold orbitron text-xs tracking-widest transition-all">
                Whitepaper
            </button>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-6 py-24 relative z-10">
        <div class="text-center mb-20">
            <h2 class="text-4xl font-black orbitron italic uppercase tracking-widest">
                Yield <span class="text-gradient">Multipliers</span>
            </h2>
            <p class="text-gray-500 text-xs mt-4 tracking-[0.5em] uppercase">Choose your growth speed</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            
            <div class="glass p-10 border-t-2 border-white/10 hover:border-cyan-500/50 transition-all group">
                <div class="flex justify-between items-start mb-8">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Base Tier</span>
                    <i data-lucide="zap" class="text-gray-600 group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="text-2xl font-black orbitron mb-2">STANDARD</h3>
                <div class="text-5xl font-black text-white my-6">0.8% <span class="text-sm font-light text-gray-500">/day</span></div>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Capping</span> <span class="text-white">300%</span></div>
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Daily ROI</span> <span class="text-white">0.8%</span></div>
                </div>
                <div class="w-full h-[1px] bg-white/5 mb-8"></div>
                <p class="text-[10px] text-gray-500 font-bold uppercase leading-relaxed italic">Default earnings for all Silver Falcon participants.</p>
            </div>

            <div class="glass p-10 border-t-2 border-cyan-500/50 shadow-[0_20px_50px_rgba(34,211,238,0.1)] relative scale-105 z-20">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-cyan-500 text-black text-[10px] font-black px-6 py-1.5 rounded-full uppercase tracking-tighter">Recommended</div>
                <div class="flex justify-between items-start mb-8">
                    <span class="text-[10px] font-black text-cyan-400 uppercase tracking-widest">Booster Lvl 1</span>
                    <i data-lucide="trending-up" class="text-cyan-400"></i>
                </div>
                <h3 class="text-2xl font-black orbitron mb-2">PREMIUM</h3>
                <div class="text-5xl font-black text-gradient my-6">0.9% <span class="text-sm font-light text-gray-500">/day</span></div>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Capping</span> <span class="text-cyan-400">400%</span></div>
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Daily ROI</span> <span class="text-cyan-400">0.9%</span></div>
                </div>
                <div class="w-full h-[1px] bg-white/10 mb-8"></div>
                <p class="text-[10px] text-cyan-400/70 font-bold uppercase leading-relaxed italic italic">Requirement: 0.8 BNB Deposit + 2.4 BNB Direct Business.</p>
            </div>

            <div class="glass p-10 border-t-2 border-white/10 hover:border-blue-500/50 transition-all group">
                <div class="flex justify-between items-start mb-8">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Booster Lvl 2</span>
                    <i data-lucide="shield-check" class="text-gray-600 group-hover:text-blue-400 transition-colors"></i>
                </div>
                <h3 class="text-2xl font-black orbitron mb-2">ULTIMATE</h3>
                <div class="text-5xl font-black text-white my-6">1.0% <span class="text-sm font-light text-gray-500">/day</span></div>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Capping</span> <span class="text-blue-400">500%</span></div>
                    <div class="flex justify-between text-xs font-bold uppercase"><span class="text-gray-500">Daily ROI</span> <span class="text-blue-400">1.0%</span></div>
                </div>
                <div class="w-full h-[1px] bg-white/5 mb-8"></div>
                <p class="text-[10px] text-gray-500 font-bold uppercase leading-relaxed italic">Requirement: 1.6 BNB Deposit + 8.0 BNB Direct Business.</p>
            </div>
            
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-24 relative z-10">
        <div class="text-center mb-20">
            <h2 class="text-4xl font-black orbitron italic">THE <span class="text-gradient">BLUEPRINT</span></h2>
            <p class="text-gray-500 text-[10px] tracking-[0.8em] uppercase mt-4">Smart Contract Protocol</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl blur opacity-0 group-hover:opacity-20 transition"></div>
                <div class="glass p-10 relative">
                    <div class="text-cyan-500 mb-6"><i data-lucide="fingerprint" class="w-12 h-12"></i></div>
                    <h4 class="text-xl font-black mb-4 orbitron italic">01. ONBOARD</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">Register using a referral username and secure your position in the Falcon network.</p>
                </div>
            </div>
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl blur opacity-0 group-hover:opacity-20 transition"></div>
                <div class="glass p-10 relative">
                    <div class="text-cyan-500 mb-6"><i data-lucide="cpu" class="w-12 h-12"></i></div>
                    <h4 class="text-xl font-black mb-4 orbitron italic">02. DEPLOY</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">Deposit minimum 0.01 BNB to activate the ROI engine. Your yield starts instantly.</p>
                </div>
            </div>
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500 to-blue-600 rounded-2xl blur opacity-0 group-hover:opacity-20 transition"></div>
                <div class="glass p-10 relative">
                    <div class="text-cyan-500 mb-6"><i data-lucide="rocket" class="w-12 h-12"></i></div>
                    <h4 class="text-xl font-black mb-4 orbitron italic">03. ASCEND</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">Boost your rank to Elite Falcon and unlock up to 30 levels of referral income.</p>
                </div>
            </div>
        </div>
    </section>

    <div id="footer-placeholder"></div>

    <style>
        .text-gradient { background: linear-gradient(to right, #22d3ee, #fff, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 24px; }
        .new-cyber-btn-home { background: white; color: black; font-weight: 900; font-family: 'Orbitron'; clip-path: polygon(10% 0, 100% 0, 90% 100%, 0 100%); transition: 0.3s; border: none; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; }
        .new-cyber-btn-home:hover { transform: scale(1.05); box-shadow: 0 0 30px rgba(255,255,255,0.4); }
    </style>

    <script src="web3-handler.js"></script>
    <script src="scripts.js"></script>
    <script>lucide.createIcons();</script>
</body>
</html>