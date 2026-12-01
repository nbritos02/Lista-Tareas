<?php
class TareaUrgente extends Tarea
{
    public function getEtiqueta(): string
    {
        return "[URGENTE] " . parent::getEtiqueta();
    }
    public function getTipo(): string
    {
        return "Urgente";
    }
}
?>