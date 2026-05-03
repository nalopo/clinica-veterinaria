<?php
class Usuario{
    private $id;
    private $username;
    private $password;

    public function __construct($username, $password, $id=0){
        $this->id=$id;
        $this->username=$username;
        $this->password=$password;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }
    public function getUsername()
    {
        return $this->username;
    }
    public function setUsername($username): self
    {
        $this->username = $username;

        return $this;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function setPassword($password): self
    {
        $this->password = $password;

        return $this;
    }
}