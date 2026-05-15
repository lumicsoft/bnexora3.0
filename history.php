<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style1.css">
    <style>
        .filter-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #888; padding: 10px 20px; border-radius: 12px;
            font-size: 10px; font-weight: 800; text-transform: uppercase;
            transition: all 0.3s;
        }
        .filter-btn.active {
            background: #f59e0b;
            color: black;
            border-color: #f59e0b;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
        }
        .history-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px; padding: 20px;
            transition: all 0.3s;
        }
        .history-card:hover { border-color: rgba(255, 215, 0, 0.3); transform: translateY(-2px); }
        /* BNB Logo Styling */
        .bnb-icon-sm { width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 4px; filter: drop-shadow(0 0 2px rgba(243, 186, 47, 0.4)); }
    </style>
</head>
<body class="bg-black text-white">

    <main class="max-w-7xl mx-auto px-6 relative z-10 pt-10">
        
        <div class="mb-10 text-center">
            <h1 class="text-3xl font-black orbitron italic uppercase tracking-tighter">Transaction <span class="text-yellow-500">History</span></h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">Detailed records of your financial activities</p>
        </div>

        <div class="premium-border p-4 mb-8">
            <div class="flex flex-wrap justify-center gap-2 md:gap-4">
                <button onclick="showHistory('deposit')" id="btn-deposit" class="filter-btn active">Deposit</button>
                <button onclick="showHistory('compounding')" id="btn-compounding" class="filter-btn">Compounding</button>
                <button onclick="showHistory('income')" id="btn-income" class="filter-btn">Income</button>
                <button onclick="showHistory('withdrawal')" id="btn-withdrawal" class="filter-btn">Withdrawals</button>
            </div>
        </div>

        <div id="history-container" class="space-y-4 pb-20">
            <div class="text-center py-20 text-gray-500 orbitron animate-pulse text-xs uppercase tracking-widest">
                Connecting to Smart Contract...
            </div>
        </div>

    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js"></script>
    <script src="components.js"></script>
    <script src="web3-handler.js"></script>
    
   <script>
    lucide.createIcons();

    async function showHistory(type) {
        const container = document.getElementById('history-container');
        const buttons = document.querySelectorAll('.filter-btn');
        
        // UI: Set Active Button
        buttons.forEach(btn => btn.classList.remove('active'));
        const activeBtn = document.getElementById('btn-' + type);
        if(activeBtn) activeBtn.classList.add('active');

        // Loading State
        container.innerHTML = `
            <div class="text-center py-20">
                <div class="inline-block animate-spin mb-4 text-yellow-500">
                    <i data-lucide="refresh-cw" class="w-8 h-8"></i>
                </div>
                <p class="text-[10px] font-bold text-gray-400 orbitron uppercase tracking-widest">Connecting Blockchain...</p>
            </div>
        `;
        lucide.createIcons();

        try {
            // MOBILE CHECK: Agar contract load nahi hua toh wait karein
            if (!window.contract) {
                container.innerHTML = `<div class="text-center py-20 text-gray-500 orbitron text-[10px]">RECONNECTING WALLET...</div>`;
                return;
            }

            const logs = await window.fetchBlockchainHistory(type);

            if(!logs || logs.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-20 border border-dashed border-white/10 rounded-3xl">
                        <p class="text-gray-500 text-[10px] font-bold orbitron uppercase tracking-widest">No ${type} found</p>
                    </div>
                `;
                return;
            }

            let html = '';
            logs.forEach(item => {
                const txType = (item.type || "").toUpperCase();
                let labelColor = "text-yellow-500"; 
                let amountColor = "text-green-400";
                let sign = "+";

                if (txType.includes('DEPOSIT')) {
                    labelColor = "text-cyan-400";
                    amountColor = "text-green-400";
                } else if (txType.includes('WITHDRAW') || txType.includes('CLAIM')) {
                    labelColor = "text-red-500";
                    amountColor = "text-red-400";
                    sign = "-";
                }

                html += `
                <div class="history-card mb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-[10px] font-black ${labelColor} uppercase tracking-tighter">${item.type}</p>
                            <p class="text-[10px] font-bold text-gray-500 uppercase mt-1">${item.date} | ${item.time}</p>
                        </div>
                        <div class="text-right">
                            <h3 class="text-lg font-black orbitron ${amountColor} flex items-center justify-end">
                                <span class="mr-1">${sign}</span>
                                ${item.amount}
                            </h3>
                            <p class="text-[8px] text-gray-500 font-bold uppercase italic">Confirmed</p>
                        </div>
                    </div>
                </div>`;
            });

            container.innerHTML = html;
            lucide.createIcons();

        } catch (err) {
            console.error("History UI Error:", err);
            container.innerHTML = `<div class="text-center py-20 text-red-500 orbitron text-[10px]">SYNC ERROR: PLEASE REFRESH</div>`;
        }
    }

    // IMPROVED LOAD LOGIC FOR MOBILE
    window.addEventListener('load', () => {
        let attempts = 0;
        const checkConnection = setInterval(() => {
            attempts++;
            if (window.contract && window.signer) {
                showHistory('deposit');
                clearInterval(checkConnection);
            }
            // 10 second tak try karega, fir stop ho jayega
            if (attempts > 20) clearInterval(checkConnection);
        }, 800); 
    });
</script>
</body>
</html>