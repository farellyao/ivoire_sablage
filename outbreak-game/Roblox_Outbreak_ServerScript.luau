--[[
    ===================================================================
    OUTBREAK: TAG & SURVIVE - SCRIPT SERVEUR ROBLOX (ServerScriptService)
    ===================================================================
    Règles :
    - Timer de 60s
    - Un joueur infecté aléatoire est désigné au début de la manche
    - Toucher un survivant lui transmet l'infection
    - Élimination du joueur infecté à la fin du chrono
    - Victoire du dernier survivant !
]]

local Players = game:GetService("Players")
local ReplicatedStorage = game:GetService("ReplicatedStorage")
local TweenService = game:GetService("TweenService")

-- Création des RemoteEvents si inexistants
local TagEvent = ReplicatedStorage:FindFirstChild("TagEvent") or Instance.new("RemoteEvent")
TagEvent.Name = "TagEvent"
TagEvent.Parent = ReplicatedStorage

local TimerEvent = ReplicatedStorage:FindFirstChild("TimerEvent") or Instance.new("RemoteEvent")
TimerEvent.Name = "TimerEvent"
TimerEvent.Parent = ReplicatedStorage

local ROUND_TIME = 60
local infectedPlayer = nil
local inGamePlayers = {}

-- Fonction pour donner une aura néon au joueur infecté
local function setInfectedVisuals(character, isInfected)
    if not character then return end
    local highlight = character:FindFirstChild("InfectedHighlight")

    if isInfected then
        if not highlight then
            highlight = Instance.new("Highlight")
            highlight.Name = "InfectedHighlight"
            highlight.FillColor = Color3.fromRGB(255, 0, 85)
            highlight.OutlineColor = Color3.fromRGB(255, 255, 255)
            highlight.FillTransparency = 0.3
            highlight.Parent = character
        end
    else
        if highlight then
            highlight:Destroy()
        end
    end
end

-- Détection de touche/collision entre joueurs
local function setupTouchDetection(player)
    local character = player.Character or player.CharacterAdded:Wait()
    local humanoidRootPart = character:WaitForChild("HumanoidRootPart")

    humanoidRootPart.Touched:Connect(function(hit)
        local otherCharacter = hit.Parent
        local otherPlayer = Players:GetPlayerFromCharacter(otherCharacter)

        if otherPlayer and infectedPlayer == player and otherPlayer ~= player then
            -- Transmettre l'infection
            setInfectedVisuals(character, false)
            infectedPlayer = otherPlayer
            setInfectedVisuals(otherCharacter, true)

            TagEvent:FireAllClients(player.Name, otherPlayer.Name)
            print(player.Name .. " a infecté " .. otherPlayer.Name .. "!")
        end
    end)
end

-- Lancement d'une manche
local function startRound()
    inGamePlayers = Players:GetPlayers()
    if #inGamePlayers < 2 then
        print("En attente d'au moins 2 joueurs...")
        task.wait(5)
        return
    end

    print("--- DEBUT DU TOUR ---")
    -- Choisir un infecté au hasard
    infectedPlayer = inGamePlayers[math.random(1, #inGamePlayers)]

    for _, plr in ipairs(inGamePlayers) do
        if plr.Character then
            setInfectedVisuals(plr.Character, plr == infectedPlayer)
            setupTouchDetection(plr)
        end
    end

    -- Compte à rebours
    for t = ROUND_TIME, 0, -1 do
        TimerEvent:FireAllClients(t, infectedPlayer and infectedPlayer.Name or "Aucun")
        task.wait(1)
    end

    -- Fin du temps : Élimination de l'infecté !
    if infectedPlayer and infectedPlayer.Character then
        local humanoid = infectedPlayer.Character:FindFirstChildOfClass("Humanoid")
        if humanoid then
            humanoid.Health = 0 -- Éliminé !
            print(infectedPlayer.Name .. " a été éliminé faute de temps !")
        end
    end

    task.wait(3)
    startRound()
end

-- Démarrage automatique
Players.PlayerAdded:Connect(function(player)
    player.CharacterAdded:Connect(function(char)
        task.wait(1)
        if infectedPlayer == player then
            setInfectedVisuals(char, true)
        end
    end)
end)

task.spawn(function()
    task.wait(5)
    while true do
        startRound()
    end
end)
