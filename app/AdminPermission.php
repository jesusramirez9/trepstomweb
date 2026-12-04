<?php

namespace App;

enum AdminPermission: string
{
    case ClientesVer = 'clientes.ver';
    case PropuestasGestionar = 'propuestas.gestionar';
    case FinanzasVer = 'finanzas.ver';
    case ContrasenasVer = 'contrasenas.ver';
    case PlantillasEditar = 'plantillas.editar';
    case UsuariosGestionar = 'usuarios.gestionar';

    public function label(): string
    {
        return match ($this) {
            self::ClientesVer => 'Ver clientes y consultas',
            self::PropuestasGestionar => 'Crear y enviar propuestas',
            self::FinanzasVer => 'Ver proyectos, cobros e ingresos',
            self::ContrasenasVer => 'Ver y enviar contraseñas de acceso',
            self::PlantillasEditar => 'Editar plantillas de mensajes',
            self::UsuariosGestionar => 'Gestionar usuarios y permisos',
        };
    }
}
