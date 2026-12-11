<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/soporte.php';

final class ContactoTest extends TestCase
{
    private const PROPUESTA = <<<'JSON'
    {
        "sujeto_tipo": "organizacion",
        "sujeto": "Las Bambas",
        "atributo": "canal",
        "valor": "demo.exf-0068@correo-personal.pe",
        "texto_literal": "Contacto del portal",
        "idioma": "es",
        "traduccion_es": null,
        "es_inferencia": false,
        "es_vacante": false
    }
    JSON;

    public function testVr9Exf0068DescartaYRegistraContactoEnCadaCampo(): void
    {
        $dato = json_decode(self::PROPUESTA, true, 512, JSON_THROW_ON_ERROR);
        $fuente = ['id' => 16, 'codigo' => 'DEMO-F-EXF-0068'];
        foreach ([$dato['valor'], 'celular 9XX XXX XXX', '+51 987 654 321', '987654321'] as $contacto) {
            foreach (['valor', 'texto_literal'] as $campo) {
                $propuesta = $dato;
                $propuesta['valor'] = 'Portal';
                $propuesta[$campo] = $contacto;
                $fuente['texto'] = $propuesta['texto_literal'];
                unset($GLOBALS['ultimaConsulta']);
                $resultado = verificarPropuesta($propuesta, $fuente, []);
                self::assertSame('VR-9', $resultado['regla']);
                [$sql, $args] = $GLOBALS['ultimaConsulta'];
                self::assertStringContainsString('INSERT INTO descarte', $sql);
                self::assertSame([16, 'VR-9', $resultado['motivo']], array_slice($args, 0, 3));
                self::assertStringNotContainsString($contacto, $args[3]);
            }
        }
    }

    public function testVr9PermiteExperienciaSinContacto(): void
    {
        $dato = json_decode(self::PROPUESTA, true, 512, JSON_THROW_ON_ERROR);
        $dato['atributo'] = 'experiencia';
        $dato['valor'] = '12 años de experiencia';
        $dato['texto_literal'] = 'DEMO-P-11 cuenta con 12 años de experiencia.';
        self::assertNull(verificarPropuesta($dato, ['texto' => $dato['texto_literal']], []));
    }
}
