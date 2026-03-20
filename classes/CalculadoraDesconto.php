<?php
class CalculadoraDesconto
{
    public function calcular(float $valor, float $percentual)
    {
       if ($percentual == 0)
       {
        return $valor;
       }
       else if( $percentual == 100){
        return 0;
       }
       else if ($valor < 0)
        {
        throw new InvalidArgumentException("Não pode valores negativos!");
       }
       else if ($percentual < 0)
       {
        throw new InvalidArgumentException("Não pode percentual negativo!");
       }
       else if ($percentual > 100)
       {
        throw new InvalidArgumentException("Percentual não deve ultrapassar os 100%!");
       }

       $valorReal = $valor - ($valor * $percentual / 100);

        return number_format($valorReal, 2, ".");
    }
}
?>