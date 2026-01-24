<?php 
    echo "戦争を開始します。";
    echo "カードが配られました。";
    echo "戦争!";
    $deck =[
                ["ハート", "A"],
                ["ハート", "K"],
                ["ハート", "Q"],
                ["ハート", "J"],
                ["ハート", "10"],
                ["ハート", "9"],
                ["ハート", "8"],
                ["ハート", "7"],
                ["ハート", "6"],
                ["ハート", "5"],
                ["ハート", "4"],
                ["ハート", "3"],
                ["ハート", "2"],
                ["クラブ", "A"],
                ["クラブ", "K"],
                ["クラブ", "Q"],
                ["クラブ", "J"],
                ["クラブ", "10"],
                ["クラブ", "9"],
                ["クラブ", "8"],
                ["クラブ", "7"],
                ["クラブ", "6"],
                ["クラブ", "5"],
                ["クラブ", "4"],
                ["クラブ", "3"],
                ["クラブ", "2"],
                ["スペード", "A"],
                ["スペード", "K"],
                ["スペード", "Q"],
                ["スペード", "J"],
                ["スペード", "10"],
                ["スペード", "9"],
                ["スペード", "8"],
                ["スペード", "7"],
                ["スペード", "6"],
                ["スペード", "5"],
                ["スペード", "4"],
                ["スペード", "3"],
                ["スペード", "2"],
                ["ダイヤ", "A"],
                ["ダイヤ", "K"],
                ["ダイヤ", "Q"],
                ["ダイヤ", "J"],
                ["ダイヤ", "10"],
                ["ダイヤ", "9"],
                ["ダイヤ", "8"],
                ["ダイヤ", "7"],
                ["ダイヤ", "6"],
                ["ダイヤ", "5"],
                ["ダイヤ", "4"],
                ["ダイヤ", "3"],
                ["ダイヤ", "2"],
            ];
            //カードがランダムに配られるようにする
                //1.カードをシャッフルする
                shuffle($deck);
                $player1_card = [];
                $player2_card = [];
                while(count($deck) >= 2){
                    //2.カードをデッキから取り出す
                    $player_card1 = array_shift($deck);
                    //手札に加える(カードを配る)
                    array_push($player1_card, $player_card1);
                     //2.カードをデッキから取り出す
                    $player_card2 = array_shift($deck);
                    //手札に加える(カードを配る)
                    array_push($player2_card, $player_card2);
                };

        //勝敗を表示
         while(!empty($player1_card) && !empty($player2_card)) {
                //手札から出す
                $card_player1 = array_shift($player1_card);
                $card_player2 = array_shift($player2_card);
                //プレイヤ―のカードの強さ比較
                //A,K,Q,Jをアラビア数字に変換する必要がある
                $number_conversion = [
                            "A" => 1,
                            "K" => 13,
                            "Q" => 12,
                            "J" => 11,
                            ];
                //それ以外の数字(文字列)は数値に変換する
                $player1_number_conversion = $number_conversion[$card_player1[1]] ?? (int)$card_player1[1];
                $player2_number_conversion = $number_conversion[$card_player2[1]] ?? (int)$card_player2[1];
                //3.プレイヤ―それぞれでカードを出す
                echo "プレイヤー1のカードは" . $card_player1[0] . "の" . $card_player1[1] . "です。";
                echo "プレイヤー2のカードは" . $card_player2[0] . "の" . $card_player2[1]. "です。";
                if($player1_number_conversion > $player2_number_conversion) {
                    echo "プレイヤ―1が勝ちました。";
                    $player1_tableau_cards = array_push($player1_card, $card_player1, $card_player2);
                    echo "プレイヤー1が勝ちました。プレイヤー1はカードを2枚もらいました。";
             }elseif($player1_number_conversion < $player2_number_conversion) {
                    echo "プレイヤ―2が勝ちました。";
                    $player2_tableau_cards = array_push($card_player2, $card_player2, $card_player1);
                    echo "プレイヤー2が勝ちました。プレイヤー2はカードを2枚もらいました。";
                }else {
                    echo "引き分けです。";
                    echo "戦争!";
                };
         }
         if(empty($player1_card)) {
            echo "プレイヤー1の手札がなくなりました。";
            echo "プレイヤー2の手札の枚数は" . count($player2_card) . "枚です。";
            echo "プレイヤー1の手札の枚数は" . count($player1_card) . "枚です。";
            echo "プレイヤー2が1位、プレイヤー1が2位です。";
         }else {
            echo "プレイヤー2の手札がなくなりました。";
            echo "プレイヤー1の手札の枚数は" . count($player1_card) . "枚です。";
            echo "プレイヤー2の手札の枚数は" . count($player2_card) . "枚です。";
            echo "プレイヤー1が1位、プレイヤー2が2位です。";
         }
        echo "戦争を終了します。";
?>