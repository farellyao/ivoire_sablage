const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const path = require('path');

const app = express();
const server = http.createServer(app);
const io = new Server(server, {
    cors: { origin: '*' }
});

app.use(express.static(path.join(__dirname, 'public')));

// Game State Management
const GAME_STATE = {
    WAITING: 'WAITING',
    COUNTDOWN: 'COUNTDOWN',
    PLAYING: 'PLAYING',
    ROUND_OVER: 'ROUND_OVER'
};

let gameState = GAME_STATE.WAITING;
let players = {};
let infectedPlayerId = null;
let roundTimer = 60;
let timerInterval = null;
let powerups = [];

const MAP_SIZE = 80;

// Helper to spawn powerups
function spawnPowerups() {
    powerups = [];
    const types = ['SPEED', 'SHIELD', 'TELEPORT'];
    for (let i = 0; i < 6; i++) {
        powerups.push({
            id: 'pu_' + Math.random().toString(36).substr(2, 9),
            type: types[Math.floor(Math.random() * types.length)],
            x: (Math.random() - 0.5) * (MAP_SIZE - 10),
            z: (Math.random() - 0.5) * (MAP_SIZE - 10)
        });
    }
}

// Bot AI generator to keep solo/small games exciting
let botCounter = 0;
function addBot() {
    botCounter++;
    const botId = 'bot_' + botCounter;
    players[botId] = {
        id: botId,
        name: 'Bot ' + botCounter,
        x: (Math.random() - 0.5) * (MAP_SIZE - 10),
        z: (Math.random() - 0.5) * (MAP_SIZE - 10),
        vx: 0,
        vz: 0,
        isInfected: false,
        isEliminated: false,
        isBot: true,
        speed: 0.3,
        shieldUntil: 0,
        score: 0
    };
    return botId;
}

// Check if enough active players exist
function checkGameStart() {
    const activePlayers = Object.values(players).filter(p => !p.isEliminated);

    // Auto add bots if less than 4 players to make it fun!
    while (Object.keys(players).length < 4) {
        addBot();
    }

    if (gameState === GAME_STATE.WAITING && Object.keys(players).length >= 2) {
        startRound();
    }
}

function startRound() {
    gameState = GAME_STATE.PLAYING;
    roundTimer = 60;
    spawnPowerups();

    // Reset all alive status
    const pIds = Object.keys(players).filter(id => !players[id].isEliminated);

    if (pIds.length <= 1) {
        // Revive everyone if only 1 survived previously
        Object.keys(players).forEach(id => {
            players[id].isEliminated = false;
            players[id].isInfected = false;
            players[id].x = (Math.random() - 0.5) * (MAP_SIZE - 10);
            players[id].z = (Math.random() - 0.5) * (MAP_SIZE - 10);
        });
    }

    const aliveIds = Object.keys(players).filter(id => !players[id].isEliminated);
    // Pick random initial infected
    infectedPlayerId = aliveIds[Math.floor(Math.random() * aliveIds.length)];

    aliveIds.forEach(id => {
        players[id].isInfected = (id === infectedPlayerId);
        players[id].shieldUntil = 0;
    });

    io.emit('roundStarted', {
        players,
        infectedPlayerId,
        roundTimer,
        powerups
    });

    if (timerInterval) clearInterval(timerInterval);

    timerInterval = setInterval(() => {
        roundTimer--;

        // Update Bot AI positions on server loop
        updateBotAI();

        // Check powerup collisions
        checkPowerupCollisions();

        io.emit('gameTick', {
            timer: roundTimer,
            players,
            infectedPlayerId,
            powerups
        });

        if (roundTimer <= 0) {
            eliminateInfected();
        }
    }, 1000);
}

function updateBotAI() {
    if (gameState !== GAME_STATE.PLAYING) return;

    const alivePlayers = Object.values(players).filter(p => !p.isEliminated);
    const infected = players[infectedPlayerId];
    if (!infected) return;

    alivePlayers.forEach(p => {
        if (!p.isBot) return;

        if (p.isInfected) {
            // Bot chases closest non-infected player
            let closest = null;
            let minDist = Infinity;
            alivePlayers.forEach(other => {
                if (other.id !== p.id && !other.isInfected) {
                    const d = Math.hypot(other.x - p.x, other.z - p.z);
                    if (d < minDist) {
                        minDist = d;
                        closest = other;
                    }
                }
            });
            if (closest) {
                const angle = Math.atan2(closest.z - p.z, closest.x - p.x);
                p.x += Math.cos(angle) * (p.speed + 0.05);
                p.z += Math.sin(angle) * (p.speed + 0.05);
            }
        } else {
            // Bot runs away from infected player
            const angle = Math.atan2(p.z - infected.z, p.x - infected.x);
            p.x += Math.cos(angle) * p.speed;
            p.z += Math.sin(angle) * p.speed;
        }

        // Keep bot in bounds
        const limit = MAP_SIZE / 2 - 2;
        p.x = Math.max(-limit, Math.min(limit, p.x));
        p.z = Math.max(-limit, Math.min(limit, p.z));

        // Check if bot tags someone
        if (p.isInfected) {
            alivePlayers.forEach(other => {
                if (other.id !== p.id && !other.isInfected && Date.now() > (other.shieldUntil || 0)) {
                    const dist = Math.hypot(other.x - p.x, other.z - p.z);
                    if (dist < 2.5) {
                        // Tag!
                        p.isInfected = false;
                        other.isInfected = true;
                        infectedPlayerId = other.id;
                        io.emit('infectionTransferred', { from: p.id, to: other.id });
                    }
                }
            });
        }
    });
}

function checkPowerupCollisions() {
    const alive = Object.values(players).filter(p => !p.isEliminated);
    powerups.forEach((pu, idx) => {
        alive.forEach(p => {
            if (Math.hypot(p.x - pu.x, p.z - pu.z) < 2) {
                // Apply powerup
                if (pu.type === 'SPEED') {
                    p.speed = 0.5;
                    setTimeout(() => { p.speed = 0.3; }, 5000);
                } else if (pu.type === 'SHIELD') {
                    p.shieldUntil = Date.now() + 4000;
                } else if (pu.type === 'TELEPORT') {
                    p.x = (Math.random() - 0.5) * (MAP_SIZE - 10);
                    p.z = (Math.random() - 0.5) * (MAP_SIZE - 10);
                }
                io.emit('powerupCollected', { playerId: p.id, powerupId: pu.id, type: pu.type });
                powerups.splice(idx, 1);
            }
        });
    });
}

function eliminateInfected() {
    clearInterval(timerInterval);

    if (infectedPlayerId && players[infectedPlayerId]) {
        players[infectedPlayerId].isEliminated = true;
        io.emit('playerEliminated', { id: infectedPlayerId, name: players[infectedPlayerId].name });
    }

    const alivePlayers = Object.values(players).filter(p => !p.isEliminated);

    if (alivePlayers.length === 1) {
        // WINNER!
        const winner = alivePlayers[0];
        winner.score += 100;
        gameState = GAME_STATE.ROUND_OVER;
        io.emit('gameOver', { winner: winner.name });

        setTimeout(() => {
            // Restart game
            startRound();
        }, 5000);
    } else if (alivePlayers.length === 0) {
        gameState = GAME_STATE.ROUND_OVER;
        io.emit('gameOver', { winner: 'Personne' });
        setTimeout(() => { startRound(); }, 5000);
    } else {
        // Next round with remaining players
        setTimeout(() => {
            startRound();
        }, 3000);
    }
}

// Socket Connection Handler
io.on('connection', (socket) => {
    console.log('Player connected:', socket.id);

    socket.on('joinGame', (name) => {
        players[socket.id] = {
            id: socket.id,
            name: name || 'Survivor_' + socket.id.substr(0, 4),
            x: (Math.random() - 0.5) * (MAP_SIZE - 10),
            z: (Math.random() - 0.5) * (MAP_SIZE - 10),
            vx: 0,
            vz: 0,
            isInfected: false,
            isEliminated: false,
            isBot: false,
            speed: 0.3,
            shieldUntil: 0,
            score: 0
        };

        socket.emit('initPlayer', { id: socket.id, state: gameState, players });
        checkGameStart();
    });

    socket.on('playerMove', (data) => {
        if (players[socket.id] && !players[socket.id].isEliminated) {
            players[socket.id].x = data.x;
            players[socket.id].z = data.z;

            // Check if player tags someone else
            if (players[socket.id].isInfected) {
                Object.values(players).forEach(other => {
                    if (other.id !== socket.id && !other.isEliminated && !other.isInfected && Date.now() > (other.shieldUntil || 0)) {
                        const dist = Math.hypot(other.x - data.x, other.z - data.z);
                        if (dist < 2.5) {
                            players[socket.id].isInfected = false;
                            other.isInfected = true;
                            infectedPlayerId = other.id;
                            io.emit('infectionTransferred', { from: socket.id, to: other.id });
                        }
                    }
                });
            }
        }
    });

    socket.on('disconnect', () => {
        console.log('Player disconnected:', socket.id);
        delete players[socket.id];
        if (infectedPlayerId === socket.id) {
            const alive = Object.keys(players).filter(id => !players[id].isEliminated);
            if (alive.length > 0) {
                infectedPlayerId = alive[0];
                players[infectedPlayerId].isInfected = true;
            }
        }
        io.emit('playerLeft', socket.id);
    });
});

const PORT = process.env.PORT || 3000;
server.listen(PORT, () => {
    console.log(`Server running on http://localhost:${PORT}`);
});
