<?php

class User extends Model

{
    public function getAll()
    {
        $stmt = $this->bd->prepare("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->bd->prepare("SELECT * FROM usuarios where id  = ?");
        $stmt->execute([$_GET["id"]]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->bd->prepare("INSERT INTO usuarios (nombre, email,password) VALUES (?, ?,?)");
        return $stmt->execute([$data['nombre'], $data['email'], $data['password']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->bd->prepare("UPDATE usuarios SET nombre = ?, email = ?, password = ? WHERE id = ?");
        return $stmt->execute([$data['nombre'], $data['email'], $data['password'], $id]);
    }

    public function delete($id)
    {
        $stmt = $this->bd->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}