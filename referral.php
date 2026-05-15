<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style1.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #050505; color: white; margin: 0; }
        .orbitron { font-family: 'Orbitron', sans-serif; }
        .bnb-icon { width: 18px; height: 18px; display: inline-block; vertical-align: middle; margin-right: 4px; filter: drop-shadow(0 0 2px rgba(243, 186, 47, 0.4)); }
        
        .premium-border { 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            background: rgba(255, 255, 255, 0.02); 
            border-radius: 16px; 
            backdrop-filter: blur(8px);
        }

        .gold-btn {
            background: linear-gradient(45deg, #f3ba2f, #f0b90b);
            color: black;
            font-weight: 800;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            text-transform: uppercase;
        }
        .gold-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(243, 186, 47, 0.2);
            filter: brightness(1.1);
        }
        .gold-btn:active { transform: translateY(0); }

        @keyframes pulse-gold {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-pulse-gold { animation: pulse-gold 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="bg-[#050505]">

    <div id="header-placeholder"></div>

    <main class="max-w-7xl mx-auto px-6 relative z-10 pt-10 pb-20">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div id="self-eligibility-box" class="premium-border p-6 bg-gradient-to-br from-yellow-500/10 to-transparent border-l-4 border-l-yellow-500 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-yellow-500/20 rounded-xl">
                        <i data-lucide="shield-check" class="text-yellow-500 w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black orbitron text-gray-400 uppercase tracking-widest mb-1">Self Qualification</p>
                        <h4 id="self-stake-display" class="text-xl font-black orbitron text-white">--- BNB</h4>
                    </div>
                </div>
                <div id="stake-level-tag" class="mt-4 inline-block px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-bold text-yellow-500 uppercase tracking-tighter">
                    Checking Stake...
                </div>
            </div>

            <div id="direct-eligibility-box" class="premium-border p-6 bg-gradient-to-br from-green-500/10 to-transparent border-l-4 border-l-green-500 shadow-xl">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-green-500/20 rounded-xl">
                        <i data-lucide="user-check" class="text-green-500 w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black orbitron text-gray-400 uppercase tracking-widest mb-1">Qualified Directs</p>
                        <h4 id="qual-directs-display" class="text-xl font-black orbitron text-white">--- Partners</h4>
                    </div>
                </div>
                <div id="direct-level-tag" class="mt-4 inline-block px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[9px] font-bold text-green-400 uppercase tracking-tighter">
                    Checking Partners...
                </div>
            </div>

            <div id="overall-status-bar" class="col-span-full hidden p-4 rounded-xl bg-yellow-500/5 border border-yellow-500/20 text-center">
                <p class="text-[11px] font-bold orbitron italic tracking-widest text-yellow-500" id="final-eligibility-text"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="premium-border p-5 bg-gradient-to-r from-blue-500/5 to-transparent border-l-4 border-l-blue-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[10px] font-black orbitron text-blue-400 uppercase tracking-widest">Direct Business</p>
                        <h3 id="total-direct-business" class="text-xl font-black orbitron text-white mt-1">0.0000 <span class="text-xs text-blue-400">BNB</span></h3>
                    </div>
                    <i data-lucide="user-plus" class="w-8 h-8 text-blue-500/20"></i>
                </div>
            </div>
            <div class="premium-border p-5 bg-gradient-to-r from-emerald-500/5 to-transparent border-l-4 border-l-emerald-500">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-[10px] font-black orbitron text-emerald-400 uppercase tracking-widest">Today's Team Business</p>
                        <h3 id="today-team-business" class="text-xl font-black orbitron text-white mt-1">0.0000 <span class="text-xs text-emerald-400">BNB</span></h3>
                    </div>
                    <i data-lucide="zap" class="w-8 h-8 text-emerald-500/20"></i>
                </div>
            </div>
        </div>
        
        <div class="premium-border p-6 mb-8 bg-gradient-to-r from-yellow-500/5 to-transparent">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <p class="text-[10px] font-black orbitron text-yellow-500 uppercase mb-1 tracking-[0.2em]">Live Network Performance</p>
                    <h2 class="text-xl font-black orbitron uppercase italic">Total Team <span class="text-yellow-500">Business</span></h2>
                </div>
                <div class="bg-black/40 px-8 py-3 rounded-2xl border border-yellow-500/20 text-center min-w-[200px]">
                    <p class="text-[9px] text-gray-500 font-bold uppercase mb-1">Active Volume</p>
                    <h3 class="text-xl font-black orbitron text-white">
                        <span id="total-team-volume">0.0000</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="premium-border p-5 text-center flex flex-col items-center">
                <i data-lucide="users" class="w-6 h-6 text-green-400 mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Direct Partners</p>
                <h3 id="direct-count" class="text-xl font-black orbitron">0</h3>
            </div>
            <div class="premium-border p-5 text-center flex flex-col items-center">
                <i data-lucide="network" class="w-6 h-6 text-emerald-400 mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Total Network</p>
                <h3 id="team-count" class="text-xl font-black orbitron">0</h3>
            </div>
            <div class="premium-border p-5 text-center flex flex-col items-center">
                <i data-lucide="banknote" class="w-6 h-6 text-yellow-500 mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Total Earnings</p>
                <h3 id="total-earned" class="text-xl font-black orbitron">0.0000</h3>
            </div>
            <div class="premium-border p-5 text-center flex flex-col items-center">
                <i data-lucide="user-plus" class="w-6 h-6 text-yellow-600 mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Direct Bonus</p>
                <h3 id="direct-earnings" class="text-xl font-black orbitron">0.0000</h3>
            </div>
            <div class="premium-border p-5 text-center flex flex-col items-center col-span-2 lg:col-span-1 border-yellow-500/20">
                <i data-lucide="layers" class="w-6 h-6 text-green-500 mb-2"></i>
                <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">Level Bonus</p>
                <h3 id="level-earnings" class="text-xl font-black orbitron">0.0000</h3>
            </div>
        </div>

        <div class="premium-border mb-8 p-6 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <h3 class="text-xl font-black orbitron uppercase italic"><span class="text-yellow-500">30 Level</span> Network Report</h3>
                <div class="flex items-center gap-3 bg-black/50 p-2 rounded-xl border border-white/10 w-full md:w-auto">
                    <span class="text-[10px] font-bold uppercase text-gray-400 ml-2">Select Level:</span>
                    <select id="levelSelect" onchange="loadLevelData(this.value)" class="bg-[#050505] text-yellow-500 font-bold outline-none cursor-pointer pr-4 py-1">
                        <option value="1">Level 1 (Directs)</option>
                        <script>
                            for(let i=2; i<=30; i++) {
                                document.write(`<option value="${i}">Level ${i}</option>`);
                            }
                        </script>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/10 text-[10px] uppercase text-gray-500">
                            <th class="p-4">Partner Address</th>
                            <th>Level</th> 
                            <th>Own Staked</th>
                            <th>Team Volume</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="team-table-body" class="text-gray-300 text-[11px] font-mono">
                        <tr>
                            <td colspan="6" class="p-10 text-center text-gray-500 italic">Syncing blockchain data...</td>
                        </tr>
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

let currentBNBPrice = 0;

function getCombinedValue(weiVal) {
    if(!weiVal || weiVal == 0) return { bnb: "0.0000", usdt: "0.00" };
    try {
        const bnbAmount = parseFloat(ethers.utils.formatEther(weiVal.toString()));
        const price = window.bnbToUsdtPrice || window.bnbPriceUsdt || currentBNBPrice || 0;
        const usdtAmount = (bnbAmount * price).toFixed(2);
        return {
            bnb: bnbAmount.toFixed(4),
            usdt: usdtAmount
        };
    } catch(e) { 
        return { bnb: "0.0000", usdt: "0.00" }; 
    }
}

function calculateEligibility(stakeWei, qualDirects) {
    const stake = parseFloat(ethers.utils.formatEther(stakeWei || "0"));
    const price = window.bnbToUsdtPrice || window.bnbPriceUsdt || currentBNBPrice || 0;
    const usdtValue = (stake * price).toFixed(2);
    
    const qD = parseInt(qualDirects || 0);
    let sLvl = 0, dLvl = 0;

    // --- 1. Stake Level Logic (Wahi rahega) ---
    if (stake >= 2.40) sLvl = 30;
    else if (stake >= 1.60) sLvl = 20;
    else if (stake >= 1.44) sLvl = 9;
    else if (stake >= 1.28) sLvl = 8;
    else if (stake >= 1.12) sLvl = 7;
    else if (stake >= 0.96) sLvl = 6;
    else if (stake >= 0.80) sLvl = 5;
    else if (stake >= 0.64) sLvl = 4;
    else if (stake >= 0.48) sLvl = 3;
    else if (stake >= 0.32) sLvl = 2;
    else if (stake >= 0.16) sLvl = 1;

    // --- 2. Directs Level Logic (Contract ke Naye 15-Direct Logic ke Hisaab se) ---
    if (qD >= 15) dLvl = 30;
    else if (qD == 14) dLvl = 28;
    else if (qD == 13) dLvl = 26;
    else if (qD == 12) dLvl = 24;
    else if (qD == 11) dLvl = 22;
    else if (qD == 10) dLvl = 20;
    else dLvl = qD; // 1 to 9 directs = 1 to 9 levels

    // Final Level dono ka minimum hoga
    const finalLevel = Math.min(sLvl, dLvl);

    // --- 3. UI Updates ---
    const selfDisplay = document.getElementById('self-stake-display');
    if(selfDisplay) {
        selfDisplay.innerHTML = `
            ${stake.toFixed(4)} <span class="text-xs text-yellow-500">BNB</span>
            <div class="text-[11px] text-gray-500 font-medium">≈ $${usdtValue} USDT</div>
        `;
    }
    
    if(document.getElementById('stake-level-tag')) {
        document.getElementById('stake-level-tag').innerText = "STAKE UNLOCKS: LVL " + sLvl;
    }
    if(document.getElementById('qual-directs-display')) {
        document.getElementById('qual-directs-display').innerText = qD + " Qualified Partners";
    }
    if(document.getElementById('direct-level-tag')) {
        document.getElementById('direct-level-tag').innerText = "DIRECTS UNLOCK: LVL " + dLvl;
    }

    const bar = document.getElementById('overall-status-bar');
    if(finalLevel > 0 && bar) {
        bar.classList.remove('hidden');
        document.getElementById('final-eligibility-text').innerHTML = `⚡ SYSTEM ACTIVE: RECEIVING INCOME FROM LEVELS 1 TO ${finalLevel}`;
    } else if (bar) {
        bar.classList.add('hidden');
    }
}

async function loadReferralData() {
    if (!window.contract || !window.signer) {
        setTimeout(loadReferralData, 1000);
        return;
    }

    try {
        const address = await window.signer.getAddress();
        const price = window.bnbToUsdtPrice || window.bnbPriceUsdt || 0;
        currentBNBPrice = price;

        const [user, extra, incomes, history] = await Promise.all([
            window.contract.users(address),
            window.contract.usersExtra(address),
            window.contract.userIncomes(address),
            window.contract.getUserHistory(address)
        ]);

        // --- 1. FIXED COUNTERS (Direct vs Team) ---
        // Contract Struct Indexing: directsCount is extra[3], teamCount is extra[4]
        const dCount = extra.directsCount !== undefined ? extra.directsCount : (extra[3] || 0);
        const tCount = extra.teamCount !== undefined ? extra.teamCount : (extra[4] || 0);
        const qDirects = extra.qualifiedDirects !== undefined ? extra.qualifiedDirects : (extra[2] || 0);

        // UI Update (BigNumber protection)
        document.getElementById('direct-count').innerText = dCount.toString();
        document.getElementById('team-count').innerText = tCount.toString();
        
        // Qualified Directs Display Update
        const qualEl = document.getElementById('qual-directs-display');
        if(qualEl) qualEl.innerText = qDirects.toString() + " Qualified Partners";

        // --- 2. BUSINESS DATA ---
        const directBusVal = user.directBusiness || user[8] || 0;
        const directData = getCombinedValue(directBusVal);
        document.getElementById('total-direct-business').innerHTML = `
            ${directData.bnb} <span class="text-xs text-blue-400">BNB</span>
            <div class="text-[10px] text-gray-500 font-medium">≈ $${directData.usdt} USDT</div>
        `;

        // --- 3. TODAY'S BUSINESS ---
        const now = Math.floor(Date.now() / 1000);
        const twentyFourHoursAgo = now - (24 * 60 * 60);
        let todayBusBNB = 0;
        if(history) {
            history.forEach(tx => {
                if (Number(tx.time) >= twentyFourHoursAgo && tx.txType === "DEPOSIT") {
                    todayBusBNB += parseFloat(ethers.utils.formatEther(tx.amount));
                }
            });
        }
        const todayData = getCombinedValue(ethers.utils.parseEther(todayBusBNB.toFixed(18)));
        document.getElementById('today-team-business').innerHTML = `
            ${todayData.bnb} <span class="text-xs text-emerald-400">BNB</span>
            <div class="text-[10px] text-gray-500 font-medium">≈ $${todayData.usdt} USDT</div>
        `;

        // --- 4. TEAM VOLUME ---
        const teamVol = getCombinedValue(user.teamBusiness || user[9] || 0);
        document.getElementById('total-team-volume').innerHTML = `
            ${teamVol.bnb} <span class="text-[10px] text-yellow-500">BNB</span>
            <div class="text-[10px] text-gray-500 font-medium">≈ $${teamVol.usdt}</div>
        `;
        
        // --- 5. EARNINGS CARDS ---
        const earnings = [
            { id: 'total-earned', val: extra.lifetimeEarnings || extra[0] || 0 },
            { id: 'level-earnings', val: incomes.level || incomes[1] || 0 },
            { id: 'direct-earnings', val: incomes.referral || incomes[5] || 0 }
        ];
        earnings.forEach(item => {
            const data = getCombinedValue(item.val);
            const el = document.getElementById(item.id);
            if(el) {
                el.innerHTML = `${data.bnb} <div class="text-[10px] text-gray-500 font-bold">$${data.usdt}</div>`;
            }
        });

        // Eligibility logic call with proper Qualified Directs variable
        calculateEligibility(user.totalDeposited || user[4], qDirects);
        loadLevelData(document.getElementById('levelSelect').value);

    } catch (err) { 
        console.error("Dashboard Load Error:", err); 
    }
}


async function loadLevelData(level) {
    const tableBody = document.getElementById('team-table-body');
    if(!tableBody) return;
    tableBody.innerHTML = `<tr><td colspan="6" class="p-10 text-center text-yellow-500 orbitron animate-pulse-gold uppercase tracking-widest text-xs">Scanning Node...</td></tr>`;

    try {
        const address = await window.signer.getAddress();
        const res = await window.contract.getLevelTeamDetails(address, level);
        const [names, wallets, joinDates, activeDeps, teamTotalDeps] = res;

        if (!wallets || wallets.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="6" class="p-10 text-center text-gray-500 italic">No partners found in Level ${level}</td></tr>`;
            return;
        }

        let html = '';
        for (let i = 0; i < wallets.length; i++) {
            if (!wallets[i] || wallets[i] === ethers.constants.AddressZero) continue;

            const active = getCombinedValue(activeDeps[i]);
            const team = getCombinedValue(teamTotalDeps[i]);
            const date = new Date(parseInt(joinDates[i].toString()) * 1000).toLocaleDateString('en-GB');

            html += `
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="p-4">
                    <div class="flex flex-col">
                        <span class="text-yellow-500 font-mono font-bold">${wallets[i].substring(0, 8)}...</span>
                        <span class="text-[10px] text-gray-400 font-black uppercase">${names[i] || 'Anonymous'}</span>
                    </div>
                </td>
                <td class="p-4"><span class="bg-white/5 text-gray-400 px-2 py-1 rounded text-[9px] font-bold">LVL ${level}</span></td>
                <td class="p-4">
                    <div class="text-gray-300 font-bold">${active.bnb}</div>
                    <div class="text-[9px] text-gray-500 font-medium">$${active.usdt}</div>
                </td>
                <td class="p-4">
                    <div class="text-gray-300 font-bold">${team.bnb}</div>
                    <div class="text-[9px] text-gray-500 font-medium">$${team.usdt}</div>
                </td>
                <td class="p-4 text-gray-500 text-[10px] font-bold">${date}</td>
                <td class="p-4">
                    ${parseFloat(active.bnb) > 0 ? 
                        '<span class="text-[9px] bg-green-500/10 text-green-400 px-2 py-1 rounded border border-green-500/20 font-black">ACTIVE</span>' : 
                        '<span class="text-[9px] bg-red-500/10 text-red-500 px-2 py-1 rounded border border-red-500/20 font-black">INACTIVE</span>'
                    }
                </td>
            </tr>`;
        }
        tableBody.innerHTML = html;
        lucide.createIcons();
    } catch (err) {
        tableBody.innerHTML = `<tr><td colspan="6" class="p-10 text-center text-red-500 orbitron text-xs">Sync Error</td></tr>`;
    }
}

setInterval(() => {
    const price = window.bnbToUsdtPrice || window.bnbPriceUsdt;
    if(price && Math.abs(price - currentBNBPrice) > 0.1) {
        currentBNBPrice = price;
        loadReferralData();
    }
}, 8000);

window.addEventListener('load', () => setTimeout(loadReferralData, 1200));
</script>
</body>
</html>