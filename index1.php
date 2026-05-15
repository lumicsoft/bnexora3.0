<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard |</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style1.css">
    <style>
        .withdraw-btn { background: linear-gradient(135deg, #ff416c, #ff4b2b) !important; color: white !important; }
        .compound-btn { background: linear-gradient(135deg, #059669, #10b981) !important; color: white !important; }
        .animate-spin-slow { animation: spin 8s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .deposit-input-box { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); padding: 12px; border-radius: 12px; width: 100%; color: white; outline: none; transition: 0.3s; }
        .deposit-input-box:focus { border-color: #eab308; box-shadow: 0 0 15px rgba(234, 179, 8, 0.2); }
        .bnb-logo-img { width: 20px; height: 20px; display: inline-block; vertical-align: middle; margin-right: 8px; filter: drop-shadow(0 0 2px rgba(243, 186, 47, 0.5)); }
        .bnb-logo-large { width: 40px; height: 40px; display: inline-block; vertical-align: middle; margin-right: 12px; }
        .luxury-table { width: 100%; border-collapse: collapse; }
        .luxury-table th { padding: 15px; text-align: left; border-bottom: 2px solid rgba(234, 179, 8, 0.2); color: #eab308; font-size: 12px; font-family: 'Orbitron'; }
        .luxury-table td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-size: 14px; font-weight: 600; }
        .income-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 12px; text-align: center; transition: 0.3s; }
        .income-card:hover { border-color: rgba(234, 179, 8, 0.3); background: rgba(234, 179, 8, 0.02); }
    </style>
</head>
<body class="bg-[#050505] text-white"> 
    <script>
        const bnbIconHTML = `<img src="https://cryptologos.cc/logos/binance-coin-bnb-logo.svg?v=024" class="bnb-logo-img" alt="BNB">`;
        const bnbIconLargeHTML = `<img src="https://cryptologos.cc/logos/binance-coin-bnb-logo.svg?v=024" class="bnb-logo-large" alt="BNB">`;
    </script>

    <main class="max-w-7xl mx-auto px-6 relative z-10 pt-10">
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
            <div class="premium-border p-4 text-center">
                <i data-lucide="database" class="w-4 h-4 mx-auto mb-2 text-gray-400"></i>
                <p class="text-[9px] font-bold text-gray-400 uppercase">Total Deposits</p>
                <h3 class="text-lg font-black orbitron"><span id="total-deposit-display">0.0000</span></h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="activity" class="w-4 h-4 mx-auto mb-2 text-green-400"></i>
                <p class="text-[9px] font-bold text-gray-400 uppercase">Active Stakes</p>
                <h3 class="text-lg font-black orbitron text-green-400"><span id="active-deposit">0.0000</span></h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="trending-up" class="w-4 h-4 mx-auto mb-2 text-green-500"></i>
                <p class="text-[9px] font-bold text-gray-400 uppercase">Total Earned</p>
                <h3 class="text-lg font-black orbitron text-green-500"><span id="lifetime-earnings-display">0.0000</span></h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="wallet-2" class="w-4 h-4 mx-auto mb-2 text-emerald-400"></i>
                <p class="text-[9px] font-bold text-gray-400 uppercase">Withdrawable</p>
                <h3 class="text-lg font-black orbitron text-emerald-400"><span id='display2'>0.0000</span></h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="award" class="w-4 h-4 mx-auto mb-2 text-yellow-500"></i>
                <p class="text-[9px] font-bold text-yellow-500 uppercase">Rank</p> 
                <h3 id="rank-display" class="text-lg font-black orbitron text-yellow-500 uppercase">NONE</h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="external-link" class="w-4 h-4 mx-auto mb-2 text-red-400"></i>
                <p class="text-[9px] font-bold text-red-400 uppercase">Total Withdrawal</p>
                <h3 class="text-lg font-black orbitron text-red-400"><span id="total-withdrawn">0.0000</span></h3>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-9 gap-3 mb-8">
            <div class="income-card border-emerald-500/30 bg-emerald-500/5">
                <i data-lucide="calendar-check" class="w-4 h-4 mx-auto mb-2 text-emerald-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Today's Income</p>
                <p id="today-total-income" class="text-xs font-black orbitron text-emerald-400">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="zap" class="w-4 h-4 mx-auto mb-2 text-yellow-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">BNB Staking Income</p>
                <p id="income-roi" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="layers" class="w-4 h-4 mx-auto mb-2 text-blue-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Level Income</p>
                <p id="income-level" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="users" class="w-4 h-4 mx-auto mb-2 text-orange-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Direct Income</p>
                <p id="income-referral" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card border-purple-500/30">
                <i data-lucide="arrow-down-right" class="w-4 h-4 mx-auto mb-2 text-purple-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Withdraw income</p>
                <p id="income-withdraw-bonus" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="shield-check" class="w-4 h-4 mx-auto mb-2 text-purple-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase"> Salary Rank Reward</p>
                <p id="income-rank" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="bar-chart-3" class="w-4 h-4 mx-auto mb-2 text-green-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Crown Growth Fund</p>
                <p id="income-growth" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card">
                <i data-lucide="plane" class="w-4 h-4 mx-auto mb-2 text-cyan-400"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Global Trip income</p>
                <p id="income-trip" class="text-xs font-black orbitron text-white">0.0000</p>
            </div>
            <div class="income-card border-yellow-500/30">
                <i data-lucide="crown" class="w-4 h-4 mx-auto mb-2 text-yellow-500"></i>
                <p class="text-[8px] text-gray-500 font-bold uppercase">Crownix Income</p>
                <p id="income-crownix" class="text-xs font-black orbitron text-yellow-500">0.0000</p>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-gradient-to-br from-cyan-500/10 to-transparent border-l-4 border-l-cyan-500">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-cyan-500/20 rounded-xl">
                        <i data-lucide="timer" class="text-cyan-400 w-6 h-6 animate-pulse"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black orbitron text-gray-400 uppercase tracking-widest mb-1">Booster Validity (60 Days)</p>
                        <h4 id="booster-timer-display" class="text-xl font-black orbitron text-white">00d 00h 00m 00s</h4>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-[9px] font-bold text-gray-500 uppercase mb-1">Current Status</p>
                    <div id="booster-status-badge" class="px-4 py-1 rounded-full text-[10px] font-black border uppercase bg-white/5">Checking...</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4 pt-4 border-t border-white/5">
                <div class="space-y-1">
                    <p class="text-[8px] text-gray-500 uppercase font-black ml-5">Investment Goal</p>
                    <div id="booster-req-deposit" class="flex items-center gap-2 text-gray-500 text-[10px] font-bold orbitron">
                        <i data-lucide="circle-dashed" class="w-3 h-3"></i> Loading Target...
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-[8px] text-gray-500 uppercase font-black ml-5">Team Business Goal</p>
                    <div id="booster-req-business" class="flex items-center gap-2 text-gray-500 text-[10px] font-bold orbitron">
                        <i data-lucide="circle-dashed" class="w-3 h-3"></i> Loading Target...
                    </div>
                </div>
            </div>

            <div class="w-full h-1.5 bg-white/5 rounded-full mt-5 overflow-hidden border border-white/10">
                <div id="booster-progress-bar" class="h-full bg-gradient-to-r from-cyan-600 to-blue-400 transition-all duration-1000" style="width: 0%"></div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-gradient-to-br from-yellow-500/10 to-transparent border-l-4 border-l-yellow-500">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-yellow-500/20 rounded-xl"><i data-lucide="crown" class="text-yellow-500 w-6 h-6 animate-bounce"></i></div>
                    <div>
                        <p class="text-[10px] font-black orbitron text-gray-400 uppercase tracking-widest mb-1">Crownix Income Timer</p>
                        <h4 id="crownix-timer-display" class="text-xl font-black orbitron text-white">00d 00h 00m 00s</h4>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-[9px] font-bold text-gray-500 uppercase mb-1">Qualification Status</p>
                    <div id="crownix-status-badge" class="px-4 py-1 rounded-full text-[10px] font-black border uppercase bg-white/5">Checking...</div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-4 text-[10px] font-bold orbitron">
                <div id="req-deposit" class="flex items-center gap-2 text-gray-500"><i data-lucide="circle-dashed" class="w-3 h-3"></i> Min 2.4 BNB Self Stake</div>
                <div id="req-business" class="flex items-center gap-2 text-gray-500"><i data-lucide="circle-dashed" class="w-3 h-3"></i> Min 4.8 BNB Direct Business</div>
            </div>
            <div class="w-full h-1.5 bg-white/5 rounded-full mt-4 overflow-hidden border border-white/10">
                <div id="crownix-progress-bar" class="h-full bg-gradient-to-r from-yellow-600 to-orange-400 transition-all duration-1000" style="width: 0%"></div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-gradient-to-r from-black/60 to-red-950/10 border-red-500/20">
            <div class="flex flex-col md:flex-row justify-between items-end mb-4">
                <div>
                    <p class="text-[10px] font-black orbitron text-red-500 uppercase mb-1">Capping Progress</p>
                    <h2 class="text-xl font-black orbitron italic uppercase">Earnings <span class="text-gray-400">Limit</span></h2>
                </div>
                <div class="text-right">
                    <span id="capping-percent" class="text-2xl font-black orbitron text-white">0%</span>
                    <p id="capping-status-tag" class="text-[9px] font-bold text-red-500 uppercase tracking-widest animate-pulse">● Active Account</p>
                </div>
            </div>
            <div class="w-full h-4 bg-white/5 rounded-full overflow-hidden border border-white/10 p-[2px]">
                <div id="capping-progress-bar" class="h-full bg-gradient-to-r from-red-600 via-orange-500 to-yellow-500 rounded-full transition-all duration-1000 shadow-[0_0_15px_rgba(239,68,68,0.4)]" style="width: 0%"></div>
            </div>
            <div class="grid grid-cols-3 gap-4 mt-6">
                <div class="text-center p-3 bg-white/5 rounded-xl border border-white/5"><p class="text-[8px] text-gray-500 font-bold uppercase">Max Limit</p><p id="cap-limit" class="text-xs font-black orbitron text-white">0.00 BNB</p></div>
                <div class="text-center p-3 bg-white/5 rounded-xl border border-white/5"><p class="text-[8px] text-gray-500 font-bold uppercase">Total Earned</p><p id="cap-earned" class="text-xs font-black orbitron text-green-400">0.00 BNB</p></div>
                <div class="text-center p-3 bg-white/5 rounded-xl border border-white/5"><p class="text-[8px] text-gray-500 font-bold uppercase">Remaining</p><p id="cap-remaining" class="text-xs font-black orbitron text-yellow-500">0.00 BNB</p></div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-gradient-to-br from-emerald-500/10 to-transparent border-l-4 border-l-emerald-500">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-emerald-500/20 rounded-xl"><i data-lucide="plane-takeoff" class="text-emerald-400 w-6 h-6"></i></div>
                    <div>
                        <p class="text-[10px] font-black orbitron text-gray-400 uppercase tracking-widest mb-1">Global Trip Progress ($5000 Goal)</p>
                        <h4 class="text-xl font-black orbitron text-white">Reward: <span class="text-emerald-400">$500 USDT</span></h4>
                    </div>
                </div>
                <div class="text-center md:text-right">
                    <p class="text-[9px] font-bold text-gray-500 uppercase mb-1">Current Cycle Business</p>
                    <div id="trip-business-display" class="text-lg font-black orbitron text-white">0.00 BNB</div>
                </div>
            </div>
            <div class="mt-6">
                <div class="flex justify-between text-[9px] font-bold orbitron mb-2"><span class="text-gray-400">PROGRESS TO NEXT REWARD</span><span id="trip-percent" class="text-emerald-400">0%</span></div>
                <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden border border-white/10">
                    <div id="trip-progress-bar" class="h-full bg-gradient-to-r from-emerald-600 to-cyan-400 transition-all duration-1000" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8">
            <p class="text-[10px] font-black orbitron text-yellow-500 uppercase mb-3">Referral Link</p>
            <div class="flex items-center gap-3 bg-black/40 p-2 pl-4 rounded-xl border border-white/10">
                <input id="refURL" type="text" readonly value="Connect wallet to see link..." class="bg-transparent border-none outline-none w-full text-xs text-gray-300 font-mono">
                <button onclick="copyLink()" class="gold-btn !py-2">COPY</button>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-yellow-500/5 border-yellow-500/20">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <div class="w-full md:w-1/2">
                    <p class="text-[10px] font-black orbitron text-yellow-500 uppercase mb-2 ml-1">Deposit Amount (BNB)</p>
                    <input type="number" id="deposit-amount" placeholder="Min 0.01 BNB" class="deposit-input-box font-black orbitron text-lg">
                </div>
                <div class="w-full md:w-1/2 md:pt-6">
                    <button onclick="handleDeposit()" id="deposit-btn" class="gold-btn w-full !py-4 orbitron font-black tracking-widest bg-gradient-to-r from-yellow-500 to-yellow-700">DEPOSIT NOW <i data-lucide="arrow-up-right" class="w-4 h-4 inline-block ml-1"></i></button>
                </div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8 bg-emerald-500/5 border-emerald-500/20">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-full md:w-1/3 text-center md:text-left">
                    <p class="text-[10px] font-black orbitron text-emerald-400 uppercase mb-1 tracking-widest">Available Network Balance</p>
                    <h2 class="text-3xl font-black orbitron text-white italic"><span id='crownix-wallet-display'>0.0000</span> <span class="text-sm text-yellow-500">BNB</span></h2>
                </div>
                <div class="w-full md:w-1/3">
                    <p class="text-[10px] font-black orbitron text-emerald-400 uppercase mb-2 ml-1">Amount</p>
                    <input type="number" id="withdraw-amount" placeholder="Min 0.01 BNB" class="deposit-input-box font-black orbitron text-lg !border-emerald-500/20 focus:!border-emerald-500">
                </div>
                <div class="w-full md:w-1/3 md:pt-6 flex flex-col gap-2">
                    <button onclick="handleWithdrawal()" class="gold-btn !bg-gradient-to-r !from-emerald-500 !to-emerald-700 w-full !py-3 orbitron font-black tracking-widest !text-white flex items-center justify-center gap-2">
                        WITHDRAW <i data-lucide="download" class="w-4 h-4"></i>
                    </button>
                    <button onclick="handleCompound()" class="gold-btn compound-btn w-full !py-3 orbitron font-black tracking-widest flex items-center justify-center gap-2">
                        COMPOUND NOW <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="premium-border p-6 mb-6 text-center bg-emerald-950/20">
            <div class="relative z-10">
                <i data-lucide="refresh-cw" class="w-6 h-6 text-yellow-500 mx-auto mb-2 animate-spin-slow"></i>
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Available to Claim</p>
                <h3 class="text-2xl font-black orbitron text-white mb-6 flex items-center justify-center gap-2">
                    <span id="compounding-balance">0.00000000</span>
                </h3>
                <div class="flex flex-col md:flex-row justify-center gap-4 max-w-2xl mx-auto">
                    <button onclick="claimIncome()" class="gold-btn withdraw-btn px-10 flex-1 py-3 text-xs uppercase tracking-widest">
                        <i data-lucide="arrow-down-to-line" class="w-3 h-3 inline-block mr-2"></i> Claim Now
                    </button>
                    <button onclick="handleCompoundDaily()" class="gold-btn px-10 flex-1 py-3 text-xs uppercase tracking-widest">
                        Compound Now <i data-lucide="zap" class="w-3 h-3 inline-block ml-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="premium-border mb-8">
            <div class="relative z-10 p-6 md:p-8">
                <h3 class="text-xl font-black orbitron mb-6 uppercase italic"><span class="text-yellow-500">Investment Tiers</span> & Returns</h3>
                <div class="overflow-x-auto">
                    <table class="luxury-table">
                        <thead>
                            <tr><th>Tier Level</th><th>Status</th><th>Daily ROI</th><th>Capping</th><th>Requirements / Details</th></tr>
                        </thead>
                        <tbody id="cp-chart-body">
                            <tr class="border-b border-white/5"><td class="font-bold text-gray-300">Base Tier</td><td class="text-blue-400 font-bold">STANDARD</td><td class="text-green-400 font-bold">0.8%</td><td class="text-white">300%</td><td class="text-xs text-gray-400">Default earnings for all Silver Falcon participants.</td></tr>
                            <tr class="border-b border-white/5 bg-yellow-500/5"><td class="font-bold text-yellow-500">Booster Lvl 1</td><td class="text-yellow-500 font-bold">PREMIUM</td><td class="text-green-400 font-bold">0.9%</td><td class="text-white">400%</td><td class="text-xs text-gray-400">0.8 BNB Deposit + 2.4 BNB Direct Business.</td></tr>
                            <tr class="border-b border-white/5"><td class="font-bold text-purple-400">Booster Lvl 2</td><td class="text-purple-500 font-bold">ULTIMATE 🔥</td><td class="text-green-400 font-bold">1.0%</td><td class="text-white">500%</td><td class="text-xs text-gray-400">1.6 BNB Deposit + 8.0 BNB Direct Business.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div id="footer-placeholder"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js"></script>
    <script src="components.js"></script>
    <script src="web3-handler.js"></script>
    <script>
        lucide.createIcons();
        
        function updateCappingUI(totalDeposit, lifetimeEarnings, boosterLevel) {
            let capMultiplier = 3; 
            if(boosterLevel == 1) capMultiplier = 4;
            if(boosterLevel == 2) capMultiplier = 5;
            let maxLimit = totalDeposit * capMultiplier;
            let earned = lifetimeEarnings;
            let remaining = maxLimit - earned;
            let percent = maxLimit > 0 ? (earned / maxLimit) * 100 : 0;
            if(percent > 100) percent = 100;
            
            const limitEl = document.getElementById('cap-limit');
            const earnedEl = document.getElementById('cap-earned');
            const remainEl = document.getElementById('cap-remaining');
            const percEl = document.getElementById('capping-percent');
            const barEl = document.getElementById('capping-progress-bar');

            if(limitEl) limitEl.innerText = maxLimit.toFixed(2) + " BNB";
            if(earnedEl) earnedEl.innerText = earned.toFixed(4) + " BNB";
            if(remainEl) remainEl.innerText = (remaining > 0 ? remaining : 0).toFixed(4) + " BNB";
            if(percEl) percEl.innerText = percent.toFixed(0) + "%";
            if(barEl) barEl.style.width = percent + "%";

            const statusTag = document.getElementById('capping-status-tag');
            if(statusTag && percent >= 90) {
                statusTag.innerText = "● Re-Topup Soon";
                statusTag.classList.remove('text-red-500');
                statusTag.classList.add('text-yellow-500');
            }
        }

        function startLiveCounter(initialBalance, dailyROIPercent, totalDeposit) {
            let currentBalance = parseFloat(initialBalance);
            let perSecond = (parseFloat(totalDeposit) * (dailyROIPercent / 100)) / 86400;
            if (window.liveCounterInterval) clearInterval(window.liveCounterInterval);
            window.liveCounterInterval = setInterval(() => {
                if (perSecond > 0) {
                    currentBalance += perSecond;
                    const display = document.getElementById('compounding-balance');
                    if(display) display.innerText = currentBalance.toFixed(8);
                }
            }, 1000);
        }

        window.updateBoosterTimer = function(joinDate, boosterLevel, selfStakeWei, directBusinessWei) {
            if (window.boosterInterval) clearInterval(window.boosterInterval);

            const startTime = joinDate ? (joinDate.toNumber ? joinDate.toNumber() : Number(joinDate)) : 0;
            const bLevel = Number(boosterLevel || 0);
            const boosterDuration = 60 * 24 * 60 * 60;
            const expiryDate = startTime + boosterDuration;

            let selfStake = 0;
            let directBus = 0;
            try {
                if(selfStakeWei) selfStake = parseFloat(ethers.utils.formatEther(selfStakeWei.toString()));
                if(directBusinessWei) directBus = parseFloat(ethers.utils.formatEther(directBusinessWei.toString()));
            } catch (e) { console.error("Booster conversion error:", e); }

            const refreshTimer = () => {
                const now = Math.floor(Date.now() / 1000);
                const timeLeft = expiryDate - now;

                const timerEl = document.getElementById('booster-timer-display');
                const badgeEl = document.getElementById('booster-status-badge');
                const barEl = document.getElementById('booster-progress-bar');
                const reqDepEl = document.getElementById('booster-req-deposit');
                const reqBusEl = document.getElementById('booster-req-business');

                if (badgeEl) {
                    if (bLevel === 2) {
                        badgeEl.innerText = "Ultimate Booster (1.0%)";
                        badgeEl.className = "px-4 py-1 rounded-full text-[10px] font-black border border-purple-500/30 bg-purple-500/10 text-purple-400";
                    } else if (bLevel === 1) {
                        badgeEl.innerText = "Premium Booster (0.9%)";
                        badgeEl.className = "px-4 py-1 rounded-full text-[10px] font-black border border-cyan-500/30 bg-cyan-500/10 text-cyan-400";
                    } else {
                        badgeEl.innerText = "Standard ROI (0.8%)";
                        badgeEl.className = "px-4 py-1 rounded-full text-[10px] font-black border border-gray-500/30 bg-gray-500/10 text-gray-400";
                    }
                }

                const setTargetUI = (el, current, target, label) => {
                    if (!el) return;
                    const isDone = current >= target;
                    el.className = `flex items-center gap-2 ${isDone ? 'text-cyan-400 font-bold' : 'text-gray-500'}`;
                    el.innerHTML = `<i data-lucide="${isDone ? 'check-circle' : 'circle-dashed'}" class="w-3 h-3"></i> ${label}`;
                };

                if (bLevel === 0) {
                    setTargetUI(reqDepEl, selfStake, 0.8, "Next: Self 0.8 BNB (0.9% ROI)");
                    setTargetUI(reqBusEl, directBus, 2.4, "Next: Direct 2.4 BNB (4X Cap)");
                } else if (bLevel === 1) {
                    setTargetUI(reqDepEl, selfStake, 1.6, "Next: Self 1.6 BNB (1.0% ROI)");
                    setTargetUI(reqBusEl, directBus, 8.0, "Next: Direct 8.0 BNB (5X Cap)");
                } else {
                    if(reqDepEl) {
                        reqDepEl.className = "text-purple-400 font-bold italic";
                        reqDepEl.innerHTML = "✅ All Booster Targets Achieved!";
                    }
                    if(reqBusEl) reqBusEl.innerHTML = "";
                }

                if (startTime > 0 && timeLeft > 0) {
                    const days = Math.floor(timeLeft / 86400), hours = Math.floor((timeLeft % 86400) / 3600), mins = Math.floor((timeLeft % 3600) / 60), secs = timeLeft % 60;
                    if(timerEl) timerEl.innerText = `${days}d ${hours}h ${mins}m ${secs}s`;
                    if(barEl) barEl.style.width = ((boosterDuration - timeLeft) / boosterDuration * 100) + "%";
                } else {
                    if(timerEl) timerEl.innerText = startTime > 0 ? "Booster Expired" : "00d 00h 00m 00s";
                }
                if (window.lucide) lucide.createIcons();
            };

            refreshTimer();
            window.boosterInterval = setInterval(refreshTimer, 1000);
        }
          
        function copyLink() {
            const refInput = document.getElementById('refURL');
            if (!refInput || refInput.value.includes("Connect wallet")) { alert("Please connect your wallet first!"); return; }
            refInput.select();
            navigator.clipboard.writeText(refInput.value);
            alert("Referral link copied!");
        }
    </script>
</body>
</html>