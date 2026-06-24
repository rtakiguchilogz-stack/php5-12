<?php

class Person
{
    protected $name;
    protected $age;

    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce()
    {
        echo "私は{$this->name}です。";
    }
}

class Teacher extends Person
{
    private $subject;

    public function __construct($name, $age, $subject)
    {
        parent::__construct($name, $age);
        $this->subject = $subject;
    }

    public function introduce()
    {
        echo "私は{$this->name}です。{$this->subject}を教えています。";
    }
}

class Student extends Person
{
    private $studentId;

    public function __construct($name, $age, $studentId)
    {
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }

    public function introduce()
    {
        echo "私は{$this->name}です。学生IDは{$this->studentId}です。";
    }
}

// 動作確認
$teacher = new Teacher("田中先生", 35, "数学");
$student = new Student("山田太郎", 18, "S001");

$teacher->introduce();
echo PHP_EOL;
$student->introduce();