/**
 * Bloombit - Shared Crypto Configuration
 * CoinGecko IDs and logo URLs (same pattern as node spacedebugger / wyomingtrust)
 */
(function (global) {
    'use strict';

    // Top coins for index ticker and Top 10 table
    const COINS_TOP = [
        'bitcoin',
        'ethereum',
        'tether',
        'binancecoin',
        'solana',
        'ripple',
        'usd-coin',
        'cardano',
        'dogecoin',
        'tron'
    ];

    // Coin metadata: CoinGecko ID -> { symbol, name }
    const COIN_META = {
        'bitcoin': { symbol: 'BTC', name: 'Bitcoin' },
        'ethereum': { symbol: 'ETH', name: 'Ethereum' },
        'tether': { symbol: 'USDT', name: 'Tether' },
        'binancecoin': { symbol: 'BNB', name: 'BNB' },
        'solana': { symbol: 'SOL', name: 'Solana' },
        'ripple': { symbol: 'XRP', name: 'XRP' },
        'usd-coin': { symbol: 'USDC', name: 'USD Coin' },
        'cardano': { symbol: 'ADA', name: 'Cardano' },
        'dogecoin': { symbol: 'DOGE', name: 'Dogecoin' },
        'tron': { symbol: 'TRX', name: 'TRON' },
        'polkadot': { symbol: 'DOT', name: 'Polkadot' },
        'polygon': { symbol: 'POL', name: 'Polygon' },
        'litecoin': { symbol: 'LTC', name: 'Litecoin' },
        'bitcoin-cash': { symbol: 'BCH', name: 'Bitcoin Cash' },
        'avalanche-2': { symbol: 'AVAX', name: 'Avalanche' },
        'shiba-inu': { symbol: 'SHIB', name: 'Shiba Inu' },
        'chainlink': { symbol: 'LINK', name: 'Chainlink' },
        'uniswap': { symbol: 'UNI', name: 'Uniswap' },
        'stellar': { symbol: 'XLM', name: 'Stellar' },
        'cosmos': { symbol: 'ATOM', name: 'Cosmos' },
        'internet-computer': { symbol: 'ICP', name: 'Internet Computer' },
        'optimism': { symbol: 'OP', name: 'Optimism' },
        'arbitrum': { symbol: 'ARB', name: 'Arbitrum' },
        'aptos': { symbol: 'APT', name: 'Aptos' },
        'filecoin': { symbol: 'FIL', name: 'Filecoin' },
        'hedera-hashgraph': { symbol: 'HBAR', name: 'Hedera' },
        'algorand': { symbol: 'ALGO', name: 'Algorand' },
        'vechain': { symbol: 'VET', name: 'VeChain' },
        'fantom': { symbol: 'FTM', name: 'Fantom' },
        'monero': { symbol: 'XMR', name: 'Monero' },
        'the-open-network': { symbol: 'TON', name: 'Toncoin' }
    };

    // Real crypto logos from CoinGecko
    const CRYPTO_LOGOS = {
        'bitcoin': '/uploads/images/coins/bitcoin.png',
        'ethereum': '/uploads/images/coins/ethereum.png',
        'tether': '/uploads/images/coins/Tether.png',
        'binancecoin': '/uploads/images/coins/bnb-icon2_2x.png',
        'solana': '/uploads/images/coins/solana.png',
        'ripple': '/uploads/images/coins/xrp-symbol-white-128.png',
        'usd-coin': '/uploads/images/coins/USD_Coin_icon.png',
        'cardano': '/uploads/images/coins/cardano.png',
        'dogecoin': '/uploads/images/coins/dogecoin.png',
        'tron': '/uploads/images/coins/tron-logo.png',
        'polkadot': '/uploads/images/coins/polkadot.png',
        'polygon': '/uploads/images/coins/polygon.png',
        'litecoin': '/uploads/images/coins/litecoin.png',
        'bitcoin-cash': '/uploads/images/coins/bitcoin-cash-circle.png',
        'avalanche-2': '/uploads/images/coins/coin-round-red.png',
        'shiba-inu': '/uploads/images/coins/shiba.png',
        'chainlink': '/uploads/images/coins/chainlink-new-logo.png',
        'uniswap': '/uploads/images/coins/uniswap-uni.png',
        'stellar': '/uploads/images/coins/stellar.png',
        'cosmos': '/uploads/images/coins/cosmos_hub.png',
        'internet-computer': '/uploads/images/coins/Internet_Computer_logo.png',
        'optimism': '/uploads/images/coins/Optimism.png',
        'arbitrum': '/uploads/images/coins/arb.jpg',
        'aptos': '/uploads/images/coins/aptos_round.png',
        'filecoin': '/uploads/images/coins/filecoin.png',
        'hedera-hashgraph': '/uploads/images/coins/hbar.png',
        'algorand': '/uploads/images/coins/download.png',
        'vechain': '/uploads/images/coins/VET_Token_Icon.png',
        'fantom': '/uploads/images/coins/Fantom_round.png',
        'monero': '/uploads/images/coins/monero_logo.png',
        'the-open-network': '/uploads/images/coins/ton_symbol.png'
    };

    // Fallback prices when API fails
    const FALLBACK_PRICES = {
        'bitcoin': { usd: 67000, usd_24h_change: -1.5 },
        'ethereum': { usd: 3200, usd_24h_change: -2.1 },
        'tether': { usd: 1, usd_24h_change: 0 },
        'binancecoin': { usd: 582, usd_24h_change: 1.5 },
        'solana': { usd: 100, usd_24h_change: 2.0 },
        'ripple': { usd: 0.55, usd_24h_change: -0.5 },
        'usd-coin': { usd: 1, usd_24h_change: 0 },
        'cardano': { usd: 0.45, usd_24h_change: 1.2 },
        'dogecoin': { usd: 0.15, usd_24h_change: 3.2 },
        'tron': { usd: 0.08, usd_24h_change: 0.5 }
    };

    // Symbol -> CoinGecko ID (for USD conversion)
    const SYMBOL_TO_COINGECKO = {};
    Object.entries(COIN_META).forEach(([id, meta]) => {
        if (meta && meta.symbol) SYMBOL_TO_COINGECKO[meta.symbol.toUpperCase()] = id;
    });

    global.BloombitCryptoConfig = {
        COINS_TOP,
        COIN_META,
        CRYPTO_LOGOS,
        FALLBACK_PRICES,
        SYMBOL_TO_COINGECKO,
        getLogo: function (coinId) {
            return CRYPTO_LOGOS[coinId] || '';
        },
        getMeta: function (coinId) {
            return COIN_META[coinId] || { symbol: (coinId || '').toUpperCase().slice(0, 4), name: coinId || '' };
        },
        getCoinIdBySymbol: function (symbol) {
            return SYMBOL_TO_COINGECKO[(symbol || '').toUpperCase()] || null;
        }
    };
})(typeof window !== 'undefined' ? window : this);
