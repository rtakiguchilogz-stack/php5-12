<?php

interface Media
{
    public function play();
}

class Music implements Media
{
    private $songTitle;

    public function __construct($songTitle)
    {
        $this->songTitle = $songTitle;
    }

    public function play()
    {
        echo "「{$this->songTitle}」を再生中" . PHP_EOL;
    }
}

class Video implements Media
{
    private $videoTitle;

    public function __construct($videoTitle)
    {
        $this->videoTitle = $videoTitle;
    }

    public function play()
    {
        echo "「{$this->videoTitle}」を再生中" . PHP_EOL;
    }
}

class Podcast implements Media
{
    private $episodeTitle;

    public function __construct($episodeTitle)
    {
        $this->episodeTitle = $episodeTitle;
    }

    public function play()
    {
        echo "ポッドキャストの「{$this->episodeTitle}」を再生中" . PHP_EOL;
    }
}


// 動作確認

$music = new Music("夜に駆ける");
$video = new Video("PHP入門講座");
$podcast = new Podcast("第1回 オブジェクト指向");

$music->play();
$video->play();
$podcast->play();