<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/soporte.php';
final class AuditorTest extends TestCase {
    private function matriz(int $n,int $cliente): array {
        $filas=[];
        for($i=1;$i<=9;$i++) $filas[]=['id'=>$i,'aplica'=>1,'afirmaciones'=>$n,'cliente'=>$cliente,'parcial'=>0,'familia'=>'Compras','nivel'=>'Gerencia','consulta_es'=>'consulta','consulta_en'=>null];
        return clasificarMatriz($filas);
    }
    public function testSinEvidenciaGeneraNueveTareas(): void {
        self::assertCount(9,$this->matriz(0,0)['vacios']); self::assertSame('Sin evidencia',$this->matriz(0,0)['celdas'][0]['estado']);
    }
    public function testSoloSugerida(): void {
        self::assertSame('Solo sugerida',$this->matriz(1,0)['celdas'][0]['estado']);
    }
    public function testEvidenciaCliente(): void {
        self::assertSame('Con evidencia del cliente',$this->matriz(1,1)['celdas'][0]['estado']);
    }
    public function testCierreTextual(): void {
        self::assertSame('Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos',$this->matriz(1,1)['mensaje']);
    }
}
