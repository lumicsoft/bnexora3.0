import { ethers } from "ethers";

// --- CONFIGURATION ---
const CONTRACT_ADDRESS = "0x61c52a956926d9cf0a24eda6840780b0f78b37cb"; 
const USDT_ADDRESS = "0x...Deplolyed_USDT_Address..."; // USDT token address yahan daalein

const CONTRACT_ABI = [
    "function registrationExt(uint256 referrerId) external",
    "function users(address) view returns (uint256 id, address referrer, uint256 referrerId, uint256 teamSize, uint256 registrationTimestamp, uint256 totalIncome, uint8 currentRank)",
    "function getUserDetails(uint userId) view returns (address userAddress, address referrerAddress, uint referrerId, uint partnersCount, uint8 activeSlotsCount, uint teamSize, uint registrationTimestamp, uint256 totalIncome, uint8 rank)",
    "function usersXMatrix(address userAddress, uint8 level) view returns (address currentReferrer, uint reinvestCount, uint heldTokenForUpgrade, uint lastSpillUnderReceiverIndex, uint totalTeamSize, uint256 totalEarning)",
    "function usersXMatrixReferrals(address userAddress, uint8 level) view returns (address[] memory referrals)",
    "function addressToId(address) view returns (uint256)",
    "function levelTokenCost(uint8) view returns (uint256)",
    "function isUserSlotActive(uint256 userId, uint8 slot) view returns (bool)",
    "function isUserExists(address user) view returns (bool)"
];

const USDT_ABI = [
    "function approve(address spender, uint256 amount) external returns (bool)",
    "function allowance(address owner, address spender) public view returns (uint256)"
];

let provider, signer, contract, usdtContract;

// --- 1. INITIALIZATION ---
async function init() {
    checkReferralURL(); // URL se ?ref=ID auto-fill karega
    if (window.ethereum) {
        try {
            provider = new ethers.providers.Web3Provider(window.ethereum, "any");
            const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
            
            signer = provider.getSigner();
            contract = new ethers.Contract(CONTRACT_ADDRESS, CONTRACT_ABI, signer);
            usdtContract = new ethers.Contract(USDT_ADDRESS, USDT_ABI, signer);

            if (accounts.length > 0) {
                if (localStorage.getItem('manualLogout') !== 'true') {
                    await setupApp(accounts[0]);
                } else {
                    updateNavbar(accounts[0]);
                }
            }
        } catch (error) {
            console.error("Init Error", error);
        }
    } else {
        alert("Wallet not detected! Trust Wallet ya MetaMask browser ka use karein.");
    }
}

// --- 2. REGISTRATION & LOGIN ---

window.handleLogin = async function() {
    try {
        if (!window.ethereum) return alert("MetaMask not found!");
        const accounts = await provider.send("eth_requestAccounts", []);
        const userAddress = accounts[0];
        
        localStorage.removeItem('manualLogout');
        const registered = await contract.isUserExists(userAddress);
        
        if (registered) {
            window.location.href = "index1.php";
        } else {
            alert("This wallet is not registered!");
            window.location.href = "register.php";
        }
    } catch (err) {
        console.error("Login Error:", err);
    }
};

window.handleRegister = async function() {
    const refInput = document.getElementById('reg-referrer'); // Yahan Referrer ID enter hogi
    if (!refInput || !refInput.value) return alert("Referrer ID required!");

    try {
        const referrerId = refInput.value;
        const userAddr = await signer.getAddress();
        const cost = await contract.levelTokenCost(1);

        // USDT Approval Logic
        const allowance = await usdtContract.allowance(userAddr, CONTRACT_ADDRESS);
        if (allowance.lt(cost)) {
            const txApp = await usdtContract.approve(CONTRACT_ADDRESS, ethers.constants.MaxUint256);
            await txApp.wait();
        }

        // Final Registration Call
        const txReg = await contract.registrationExt(referrerId);
        await txReg.wait();
        
        localStorage.removeItem('manualLogout');
        window.location.href = "index1.php";
    } catch (err) {
        alert("Error: " + (err.reason || err.message));
    }
};

// --- 3. DASHBOARD DATA FETCHING ---

async function fetchAllData(address) {
    try {
        const userId = await contract.addressToId(address);
        if (userId.isZero()) return;

        // Fetch user summary via getUserDetails helper
        const d = await contract.getUserDetails(userId);
        
        updateText('user-id-display', "ID: " + userId.toString());
        updateText('referrer-id-display', "Ref ID: " + d.referrerId.toString());
        updateText('total-income-display', format(d.totalIncome));
        updateText('partners-count', d.partnersCount.toString());
        updateText('team-size', d.teamSize.toString());
        updateText('rank-display', getRankName(d.rank));

        // Referral Link Generator (Using User ID)
        const baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '');
        const refUrl = `${baseUrl}/register.php?ref=${userId.toString()}`;
        if (document.getElementById('refURL')) {
            document.getElementById('refURL').value = refUrl;
        }

        // Active Slots Highlight (Level 1 to 12)
        for(let i = 1; i <= 12; i++) {
            const isActive = await contract.isUserSlotActive(userId, i);
            const slotCard = document.getElementById(`slot-card-${i}`);
            if(slotCard && isActive) slotCard.classList.remove('slot-locked');
        }

    } catch (e) {
        console.error("Data Load Error:", e);
    }
}

// 14-Node Tree Logic (Mapping referrals array to UI)
window.loadTreeData = async function(level) {
    const userAddr = await signer.getAddress();
    // stats: currentReferrer, reinvestCount, heldTokenForUpgrade, lastSpill, totalTeam, totalEarning
    const stats = await contract.usersXMatrix(userAddr, level);
    const referrals = await contract.usersXMatrixReferrals(userAddr, level);
    
    updateText('slot-id-header', "Level " + level);
    updateText('cycle-display', "Cycles: " + stats.reinvestCount.toString());
    updateText('slot-earnings', format(stats.totalEarning));

    // nodes mapping (Exactly 14 spots)
    const nodeCircles = document.querySelectorAll('.node-circle');
    nodeCircles.forEach((circle, index) => {
        circle.classList.remove('node-filled');
        // referrals array index matches the node position
        if (referrals[index] && referrals[index] !== ethers.constants.AddressZero) {
            circle.classList.add('node-filled');
            circle.innerText = (index + 1);
        } else {
            circle.innerText = "";
        }
    });
};

// --- 4. SYSTEM UTILS ---

async function setupApp(address) {
    const network = await provider.getNetwork();
    if (network.chainId !== 97) { // BSC Testnet
        await window.ethereum.request({
            method: 'wallet_switchEthereumChain',
            params: [{ chainId: '0x61' }], // 0x61 = 97
        });
    }

    const registered = await contract.isUserExists(address);
    const path = window.location.pathname;

    if (!registered) {
        if (!path.includes('register')) window.location.href = "register.php";
    } else {
        if (path.includes('register') || path.endsWith('index.php')) window.location.href = "index1.php";
        await fetchAllData(address);
    }
    updateNavbar(address);
    showLogoutIcon(address);
}

function checkReferralURL() {
    const urlParams = new URLSearchParams(window.location.search);
    const ref = urlParams.get('ref'); // ID base referral
    if (ref && document.getElementById('reg-referrer')) {
        document.getElementById('reg-referrer').value = ref;
    }
}

const format = (val) => ethers.utils.formatUnits(val || "0", 18);
const updateText = (id, val) => { if(document.getElementById(id)) document.getElementById(id).innerText = val; };

function getRankName(r) {
    const ranks = ["Beginner", "Bronze", "Silver", "Gold", "Diamond"];
    return ranks[r] || "NONE";
}

function updateNavbar(addr) {
    const btn = document.getElementById('connect-btn');
    if(btn) btn.innerText = addr.substring(0,6) + "..." + addr.substring(38);
}

window.handleLogout = function() {
    localStorage.setItem('manualLogout', 'true');
    window.location.href = "index.php";
};

window.addEventListener('load', init);
