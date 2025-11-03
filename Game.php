<?php
        class Game {
            public function start(){
                  // 2～5の範囲で数字を入れない限り、入力を求められ続けるループ処理
                while (true) {
                    echo "プレイヤーの人数を2～5人の範囲で選択してください > ";
                    $playerPeople = fgets(STDIN);
                    if ($playerPeople >= 2 && $playerPeople <= 5 ){
                        echo "戦争を開始します";
                        break;
                    }else{
                        echo "2～5の整数を入力してください。.\n";
                    };
                };
            }
          
            public function cardDistribute() {
                $Cards = [];
                $numberOfCards = 52;
                for($i=1; $i <= $numberOfCards; $i++){
                    echo array_push($Cards);
                };
                shuffle($Cards);
            }
        }
        $num = new Game();
        $num ->start();
        echo $num ->cardDistribute();
?>