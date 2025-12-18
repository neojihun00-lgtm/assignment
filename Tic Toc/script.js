let board = ["", "", "", "", "", "", "", "", ""];
let currentPlayer = "X";
let gameActive = true;

const winningCombinations = [
    [0,1,2], [3,4,5], [6,7,8],
    [0,3,6], [1,4,7], [2,5,8],
    [0,4,8], [2,4,6]
];

const cells = document.querySelectorAll(".cell");
const message = document.getElementById("message");
const resetBtn = document.getElementById("resetBtn");

// Handle cell click
function handleCellClick(e){
    const index = e.target.getAttribute("data-index");
    if(board[index] !== "" || !gameActive) return;

    board[index] = currentPlayer;
    e.target.textContent = currentPlayer;
    checkWinner();
    currentPlayer = currentPlayer === "X" ? "O" : "X";
    if(gameActive) message.textContent = `Player ${currentPlayer}'s turn`;
}

// Check for winner
function checkWinner(){
    let roundWon = false;
    for(let combo of winningCombinations){
        const [a,b,c] = combo;
        if(board[a] && board[a] === board[b] && board[a] === board[c]){
            roundWon = true;
            break;
        }
    }

    if(roundWon){
        message.textContent = `Player ${currentPlayer} wins!`;
        gameActive = false;
        return;
    }

    if(!board.includes("")){
        message.textContent = "It's a draw!";
        gameActive = false;
    }
}

// Reset game
function resetGame(){
    board = ["", "", "", "", "", "", "", "", ""];
    currentPlayer = "X";
    gameActive = true;
    message.textContent = `Player ${currentPlayer}'s turn`;
    cells.forEach(cell => cell.textContent = "");
}

cells.forEach(cell => cell.addEventListener("click", handleCellClick));
resetBtn.addEventListener("click", resetGame);
