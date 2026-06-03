<?php 

class Game {
    //TODO: Enable board values customization
    const ROWS = 4;
    const COLUMNS = 4;
    const NOT_PUSHED = "X";
    const PUSHED = "O";
    const DIRECTIONS = [
        [0, 0],   
        [-1, 0],  
        [1, 0],  
        [0, 1], 
        [0, -1]   
    ];
    const ASK_BOARD = "Do you want clean Board?(yes,no)";
    const END_MSG = "Door unlocked! YEAH!";
    
    private array $boxes;

    public function __construct() {
        $option = readline(self::ASK_BOARD);
        if(strcasecmp($option,"yes") == 0)  $this->initializeCleanBoard();
        else $this->initializeRandomBoard();
    }

    public function print(): void {
        for($i = 0; $i < self::ROWS; ++$i) {
            for($j = 0; $j < self::COLUMNS; ++$j) {
                if($this->boxes[$i][$j]) echo self::PUSHED;
                else echo self::NOT_PUSHED;
                echo " ";
            }
            echo PHP_EOL;
        }
    }

    public function pushBox(int $i, int $j): void {
        foreach(self::DIRECTIONS as [$x,$y]) {
            $currentRow =  $i+$x;
            $currentColumn = $j+$y;
            if(isset($this->boxes[$currentRow][$currentColumn])) $this->switchBox($currentRow,$currentColumn);
        }
        $this->print();
    }

    private function initializeCleanBoard(): void {
        for($i = 0; $i < self::ROWS; ++$i) {
            $this->boxes[$i] = array_fill(0,self::COLUMNS,false);
        }
    }

    private function initializeRandomBoard(): void {
        for($i = 0; $i < self::ROWS; ++$i) {
            for($j = 0; $j < self::COLUMNS; ++$j) {
                //Joder, esta línea, no?¿ :D
                $this->boxes[$i][$j] = random_int(0,1) ? true : false;
            }
        }
    }

    private function switchBox(int $x, int $y): void {
        $this->boxes[$x][$y] = !$this->boxes[$x][$y];
    }

    public function endGame(): bool {
        if($this->checkFinish()) {
            echo self::END_MSG;
            return true;
        }
        return false;
    }

    private function checkFinish(): bool {
        foreach($this->boxes as $row) {
            foreach($row as $box) {
                if(!$box) return false;
            }
        }
        return true;
    }
}
?>