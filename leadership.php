<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leadership | Falcon Series</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="stylesheet" href="style1.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #050505; color: white; margin: 0; }
        .orbitron { font-family: 'Orbitron', sans-serif; }
        
        .premium-border { 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            background: rgba(255, 255, 255, 0.02); 
            border-radius: 16px; 
            backdrop-filter: blur(8px);
        }
        
        .bnb-icon { width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-right: 4px; }
        
        .table-container { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
        .table-container::-webkit-scrollbar { display: none; }
        .table-container table { min-width: 700px; }

        .rank-tag {
            font-size: 10px; font-weight: 900; text-transform: uppercase;
            letter-spacing: 1px; padding: 2px 8px; border-radius: 4px;
            background: rgba(243, 186, 47, 0.1); color: #f3ba2f;
            border: 1px solid rgba(243, 186, 47, 0.2);
        }

        @keyframes soft-pulse {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 0.8; }
        }
        .animate-soft-pulse { animation: soft-pulse 2s infinite ease-in-out; }

        @media (max-width: 768px) {
            .main-content { padding-top: 20px; }
        }
    </style>
</head>
<body class="bg-[#050505]">

    <div id="header-placeholder"></div>

    <main class="max-w-7xl mx-auto px-4 md:px-6 relative z-10 pt-10 pb-24 main-content">
        
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-4xl font-black orbitron italic uppercase tracking-tighter">
                    Leadership <span class="text-yellow-500">Protocol</span>
                </h1>
                <p class="text-gray-400 text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] mt-2">
                    Exclusive Rank Rewards & Monthly Salary
                </p>
            </div>
            <div class="rank-tag orbitron self-start md:self-center">Elite Performance tracking</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-8">
            <div class="premium-border p-6 flex items-center justify-between border-l-4 border-l-yellow-500 shadow-lg shadow-yellow-500/5">
                <div>
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Current Status</p>
                    <h2 id="rank-display" class="text-xl md:text-3xl font-black orbitron text-white uppercase italic mt-1">
                        LOADING...
                    </h2>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <p id="rank-bonus-display" class="text-green-400 font-bold text-[9px] uppercase italic">System Synchronized</p>
                    </div>
                </div>
                <div class="p-4 bg-yellow-500/5 rounded-2xl border border-yellow-500/10">
                    <i data-lucide="crown" class="w-10 h-10 text-yellow-500"></i>
                </div>
            </div>
            
            <div class="premium-border p-6 flex items-center justify-between border-l-4 border-l-gray-600">
                <div>
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Next Milestone</p>
                    <h2 id="next-rank-display" class="text-xl md:text-3xl font-black orbitron text-white italic mt-1">Next <span class="text-yellow-500">Goal</span></h2>
                    <p id="next-salary-display" class="text-gray-400 font-bold text-[9px] mt-2 uppercase tracking-tighter">Calculating Target...</p>
                </div>
                <div class="p-4 bg-white/5 rounded-2xl border border-white/10">
                    <i data-lucide="trending-up" class="w-10 h-10 text-gray-400"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-8">
            <div class="premium-border p-4 text-center">
                <i data-lucide="wallet" class="w-5 h-5 text-green-400 mx-auto mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase">Unclaimed Reward</p>
                <h3 id="rank-reward-available" class="text-sm md:text-lg font-black orbitron flex items-center justify-center">0.000</h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="bar-chart-3" class="w-5 h-5 text-yellow-500 mx-auto mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase">Total Earned</p>
                <h3 id="total-rank-earned" class="text-sm md:text-lg font-black orbitron flex items-center justify-center">0.000</h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="zap" class="w-5 h-5 text-emerald-400 mx-auto mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase">Strong Leg</p>
                <h3 id="power-leg-volume" class="text-sm md:text-lg font-black orbitron flex items-center justify-center">0.000</h3>
            </div>
            <div class="premium-border p-4 text-center">
                <i data-lucide="users" class="w-5 h-5 text-blue-400 mx-auto mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase">Other Legs</p>
                <h3 id="other-legs-volume" class="text-sm md:text-lg font-black orbitron flex items-center justify-center">0.000</h3>
            </div>
        </div>

        <div class="premium-border p-6 md:p-8 mb-6 bg-gradient-to-br from-white/[0.02] to-transparent">
            <div class="flex items-center gap-3 mb-8">
                <i data-lucide="bar-chart-big" class="w-5 h-5 text-yellow-500"></i>
                <h3 class="text-xs md:text-sm font-black orbitron uppercase italic">Qualification <span class="text-yellow-500 text-base">Progress</span></h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Power Leg (50% Cont.)</p>
                        <p id="power-progress-percent" class="text-yellow-500 font-black orbitron text-sm">0%</p>
                    </div>
                    <div class="h-3 bg-white/5 rounded-full overflow-hidden border border-white/5">
                        <div id="power-progress-bar" class="h-full bg-gradient-to-r from-yellow-700 via-yellow-500 to-yellow-400 transition-all duration-1000" style="width: 0%"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span id="current-power-val" class="text-sm font-black orbitron text-white">0.00</span>
                        <span class="text-gray-600 text-[10px] font-bold">/</span>
                        <span id="target-power-val" class="text-[11px] font-black orbitron text-gray-400">0.00 BNB</span>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Other Legs (50% Cont.)</p>
                        <p id="other-progress-percent" class="text-yellow-500 font-black orbitron text-sm">0%</p>
                    </div>
                    <div class="h-3 bg-white/5 rounded-full overflow-hidden border border-white/5">
                        <div id="other-progress-bar" class="h-full bg-gradient-to-r from-yellow-700 via-yellow-500 to-yellow-400 transition-all duration-1000" style="width: 0%"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span id="current-other-val" class="text-sm font-black orbitron text-white">0.00</span>
                        <span class="text-gray-600 text-[10px] font-bold">/</span>
                        <span id="target-other-val" class="text-[11px] font-black orbitron text-gray-400">0.00 BNB</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-8 relative overflow-hidden group">
            <div class="absolute inset-0 bg-yellow-500/5 blur-xl group-hover:bg-yellow-500/10 transition-all duration-500"></div>
            <div class="relative premium-border border-l-4 border-l-yellow-500 p-4 md:p-6 flex flex-col md:flex-row items-center gap-4">
                <div class="flex-shrink-0 w-12 h-12 bg-yellow-500/10 rounded-full flex items-center justify-center border border-yellow-500/20">
                    <i data-lucide="alert-circle" class="w-6 h-6 text-yellow-500 animate-soft-pulse"></i>
                </div>
                <div class="text-center md:text-left flex-grow">
                    <h4 class="orbitron text-xs md:text-sm font-black text-white uppercase italic tracking-wider mb-1">
                        Salary Maintenance <span class="text-yellow-500">Requirement</span>
                    </h4>
                    <p class="text-[10px] md:text-xs text-gray-400 font-medium leading-relaxed">
                        Get <span class="text-yellow-500 font-black text-xs">10% EVERY MONTH</span> new business in <span class="text-white font-bold italic">Weeker Leg</span> to continue your salary rewards.
                    </p>
                </div>
                <div class="hidden md:block">
                    <div class="px-4 py-2 bg-yellow-500/10 rounded-lg border border-yellow-500/20 orbitron text-[10px] font-black text-yellow-500 uppercase italic">
                        Active Protocol
                    </div>
                </div>
            </div>
        </div>

        <div class="premium-border p-6 mb-8">
            <h3 class="text-sm font-black orbitron uppercase italic mb-6 flex items-center gap-2">
                <i data-lucide="list-checks" class="w-4 h-4 text-yellow-500"></i>
                Falcon Series <span class="text-yellow-500">Income Matrix</span>
            </h3>
            <div class="table-container">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase text-gray-500 border-b border-white/10">
                            <th class="p-4"> Rank</th>
                            <th>Reward/Salary</th>
                            <th>Strong Req.</th>
                            <th>Other Req.</th>
                        </tr>
                    </thead>
                    <tbody id="income-matrix-body" class="text-gray-400 text-[11px] font-mono">
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">BRONZE FALCON</td><td class="text-yellow-500"><div class="bnb-val">0.08</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">2.4</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">2.4</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">SILVER FALCON</td><td class="text-yellow-500"><div class="bnb-val">0.16</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">7</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">7</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">GOLDEN FALCON</td><td class="text-yellow-500"><div class="bnb-val">0.4</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">20.5</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">20.5</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">PLATINUM FALCON</td><td class="text-yellow-500"><div class="bnb-val">0.95</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">79</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">79</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">DIAMOND FALCON</td><td class="text-yellow-500"><div class="bnb-val">2.12</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">236</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">236</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">ELITE FALCON</td><td class="text-yellow-500"><div class="bnb-val">4.8</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">787</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">787</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">ROYAL FALCON</td><td class="text-yellow-500"><div class="bnb-val">24</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">2360</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">2360</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">CROWN FALCON</td><td class="text-yellow-500"><div class="bnb-val">79</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">7867</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">7867</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">IMPERIAL FALCON</td><td class="text-yellow-500"><div class="bnb-val">236</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">23599</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">23599</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                        <tr class="border-b border-white/5 hover:bg-yellow-500/5 transition-colors"><td class="p-4 font-bold text-white italic">FALCON SUPREME</td><td class="text-yellow-500"><div class="bnb-val">787</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">78665</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td><td><div class="bnb-val">78665</div> BNB<div class="text-[9px] text-gray-500 italic usdt-val">$0.00</div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="footer-placeholder"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js"></script>
    <script src="components.js"></script>
    <script src="web3-handler.js"></script>
    <script>
    lucide.createIcons();

    // FIXED: Rank names from contract logic
    const RANK_TARGETS = [2.4, 7, 20.5, 79, 236, 787, 2360, 7867, 23599, 78665];
    const RANK_NAMES_LIST = ["Bronze Falcon", "Silver Falcon", "Golden Falcon", "Platinum Falcon", "Diamond Falcon", "Elite Falcon", "Royal Falcon", "Crown Falcon", "Imperial Falcon", "Falcon Supreme"];

    async function fetchLeadershipData(address) {
        if (!window.contract) return;
        try {
            const [user, extra, incomes] = await Promise.all([
                window.contract.users(address),
                window.contract.usersExtra(address),
                window.contract.userIncomes(address)
            ]);

            const currentRankIdx = extra.rank || 0; // 0 to 10
            const maxLeg = parseFloat(ethers.utils.formatEther(extra.maxLeg || "0"));
            const totalTeamBus = parseFloat(ethers.utils.formatEther(user.teamBusiness || "0"));
            const otherLegs = totalTeamBus - maxLeg;

            // Display Current Rank (Fix: No double Falcon)
            const rankName = await window.contract.getRankName(address);
            document.getElementById('rank-display').innerText = rankName.toUpperCase() || "NO RANK";

            // Next Rank Target Logic
            if (currentRankIdx < 10) {
                const target = RANK_TARGETS[currentRankIdx];
                const nextRankName = RANK_NAMES_LIST[currentRankIdx];
                
                document.getElementById('next-rank-display').innerHTML = `Next: <span class="text-yellow-500">${nextRankName.toUpperCase()}</span>`;
                document.getElementById('target-power-val').innerText = target.toFixed(2) + " BNB";
                document.getElementById('target-other-val').innerText = target.toFixed(2) + " BNB";

                // Progress Calculation
                const powerPerc = Math.min((maxLeg / target) * 100, 100);
                const otherPerc = Math.min((otherLegs / target) * 100, 100);

                document.getElementById('power-progress-percent').innerText = powerPerc.toFixed(1) + "%";
                document.getElementById('power-progress-bar').style.width = powerPerc + "%";
                document.getElementById('other-progress-percent').innerText = otherPerc.toFixed(1) + "%";
                document.getElementById('other-progress-bar').style.width = otherPerc + "%";
            } else {
                document.getElementById('next-rank-display').innerText = "MAX RANK ACHIEVED";
            }

            // Stats Update
            document.getElementById('current-power-val').innerText = maxLeg.toFixed(3);
            document.getElementById('current-other-val').innerText = otherLegs.toFixed(3);
            document.getElementById('power-leg-volume').innerText = maxLeg.toFixed(3);
            document.getElementById('other-legs-volume').innerText = otherLegs.toFixed(3);
            
            const unclaimed = parseFloat(ethers.utils.formatEther(incomes.rank || "0"));
            document.getElementById('rank-reward-available').innerText = unclaimed.toFixed(3);
            document.getElementById('total-rank-earned').innerText = parseFloat(ethers.utils.formatEther(extra.lifetimeEarnings || "0")).toFixed(3);

        } catch (e) {
            console.error("Leadership Fetch Error:", e);
        }
    }

    function getDualDisplay(weiVal) {
        if(!weiVal || weiVal == 0) return { bnb: "0.000", usdt: "0.00" };
        try {
            const bnb = (typeof weiVal === 'number') ? weiVal : parseFloat(ethers.utils.formatEther(weiVal.toString()));
            const price = window.bnbPriceUsdt || window.bnbToUsdtPrice || 580; 
            const usdt = (bnb * price).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            return { bnb: bnb.toFixed(3), usdt: usdt };
        } catch(e) { 
            return { bnb: "0.000", usdt: "0.00" }; 
        }
    }

    function updateIncomeMatrixUSDT() {
        const price = window.bnbPriceUsdt || window.bnbToUsdtPrice || 580;
        const rows = document.querySelectorAll('#income-matrix-body tr');
        rows.forEach(row => {
            const bnbElements = row.querySelectorAll('.bnb-val');
            const usdtElements = row.querySelectorAll('.usdt-val');
            bnbElements.forEach((el, index) => {
                const bnbAmount = parseFloat(el.innerText);
                const usdtValue = (bnbAmount * price).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                if(usdtElements[index]) usdtElements[index].innerText = `$${usdtValue}`;
            });
        });
    }

    window.addEventListener('load', () => {
        const userAccount = localStorage.getItem('userAccount');
        updateIncomeMatrixUSDT();
        if (userAccount) {
            setTimeout(() => fetchLeadershipData(userAccount), 1500);
        } else {
            document.getElementById('rank-display').innerText = "CONNECT WALLET";
        }
    });
</script>
</body>
</html>