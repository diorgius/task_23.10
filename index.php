<?php
    interface TransportInterface 
    {
        public function goForward();
        public function goBackward();
        public function extraSkill();
        public function signal();
        public function wiper();
        }

    abstract class Transport implements TransportInterface
    {
        public $skill = '';

        public function goForward() 
        {
            echo 'Еду вперед' . PHP_EOL;
        }
        public function goBackward()
        {
            echo 'Еду Назад' . PHP_EOL;
        }
        public function extraSkill() 
        {
            echo $this->skill . PHP_EOL;
        }
            public function signal()
        {
            echo 'BEEP' . PHP_EOL;
        }
        public function wiper()
        {
            echo 'Дворники включены' . PHP_EOL;
        }
    }

    class Cars extends Transport
    {
        public $model = 'ВАЗ 2101';
        public $salon = 'Кожа';
        public $skill = 'Закись азота';
        public function extraSkill() 
        {
            echo $this->skill . PHP_EOL;
        }

    }

    class Tanks extends Transport
    {
        public $model = 'Т-90';
        public $salon = 'Металл';
        public $skill = 'Стреляю';
        public function extraSkill() 
        {
            echo $this->skill . PHP_EOL;
        }
    }

    class SpecialVehicles extends Transport
    {
        public $model = 'Беларусь';
        public $salon = 'Дермонтин';
        public $skill = 'Копаю';
        public function extraSkill() 
        {
            echo $this->skill . PHP_EOL;
        }
    }

    class TransportControll 
    {
        public function goForward(TransportInterface $transport)
        {
            $transport->goForward();
        }
        public function goBackward(TransportInterface $transport)
        {
            $transport->goBackward();
        }
        public function extraSkill(TransportInterface $transport)
        {
            $transport->extraSkill();
        }
    }

    $car = new Cars();
    $tank = new Tanks();
    $specialvehicle = new SpecialVehicles();

    $transport = $tank;

    echo $transport->salon . PHP_EOL;
    $transport->signal();
    $transport->wiper();

    $transportControll  = new TransportControll();
    $transportControll->goForward($transport);
    $transportControll->goBackward($transport);
    $transportControll->extraSkill($transport);
