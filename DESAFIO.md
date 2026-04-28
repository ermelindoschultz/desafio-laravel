# Desafio Tecnico: Busca de Veiculos

## Contexto

Este projeto ja possui:

- CRUD REST de veiculos
- listagem paginada na API
- listagem paginada na tela inicial em Vue + Inertia
- campo visual de busca na interface, mas sem comportamento implementado

O objetivo deste desafio e completar a funcionalidade de busca de veiculos, cobrindo backend e frontend.

## Objetivo

Implementar a busca de veiculos por texto, permitindo que o usuario pesquise na listagem principal e que a API REST tambem suporte esse filtro.

## Escopo esperado

### Backend

Evoluir a listagem de veiculos para aceitar um termo de busca opcional.

Requisitos:

- criar uma rota para busca e substituí-la na raiz. 
- a rota deve seguir os melhores padrões REST.
- filtrar veiculos por campos relevantes
- manter a paginacao funcionando junto com a busca
- preservar os filtros ao navegar entre paginas

### Frontend

Transformar o campo de busca existente na tela inicial em uma busca funcional.

Requisitos:

- usar o input ja existente na interface
- enviar o termo para a listagem
- atualizar os resultados exibidos
- manter a navegacao paginada consistente com o termo atual
- exibir um estado vazio quando nao houver resultados
- manter a experiencia simples e clara
- Só buscar caso o usuário digite a partir de 3 caracteres

## Regras

- nao remover a paginacao existente
- nao modificar os endpoints atuais de CRUD
- nao substituir Laravel/Inertia por outra abordagem
- evitar overengineering
- manter o estilo do projeto