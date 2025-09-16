# Calculadora de Imposto de Renda - Pessoa Física

Este projeto calcula o Imposto de Renda anual para pessoas físicas, conforme as faixas e regras vigentes no Brasil.

## Como funciona

Informe sua renda anual na página inicial e veja o valor do imposto devido, a faixa em que se enquadra e o cálculo detalhado.

## Tabela de Faixas, Alíquotas e Deduções

| Faixa         | Renda Anual (R$)           | Alíquota (%) | Parcela a Deduzir Anual (R$) |
|---------------|----------------------------|--------------|------------------------------|
| Faixa 1       | até 25.344,00              | 0            | 0,00                         |
| Faixa 2       | 25.344,01 a 33.919,80      | 7,5          | 1.900,80                     |
| Faixa 3       | 33.919,81 a 45.012,60      | 15           | 4.444,80                     |
| Faixa 4       | 45.012,61 a 55.976,16      | 22,5         | 7.820,76                     |
| Faixa 5       | acima de 55.976,16         | 27,5         | 10.619,52                    |

## Exemplo de cálculo

- **Renda anual:** R$ 30.000,00 (Faixa 2)
- **Alíquota:** 7,5%
- **Imposto bruto:** R$ 30.000,00 × 7,5% = R$ 2.250,00
- **Parcela a deduzir anual:** R$ 1.900,80
- **Imposto devido:** R$ 2.250,00 - R$ 1.900,80 = R$ 349,20
