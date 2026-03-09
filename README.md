# StudyManager API

API RESTful desenvolvida para gerenciamento de usuarios, cursos e matriculas.

## Tecnologias utilizadas

- PHP
- Laravel
- Eloquent ORM
- MySQL

## Funcionalidades

- Cadastro de usuarios
- Cadastro de cursos
- Matricula de usuarios em cursos
- Consulta de cursos de um usuario

## Estrutura do Projeto

A aplicacao foi organizada seguindo principios de Arquitetura Limpa:

Controllers: responsaveis por receber as requisicoes da API  
Models: representam as entidades do sistema  
Routes: definem os endpoints da API  
Migrations: responsaeis pela criacao das tabelas no banco

## Endpoints

### Users

POST /users  
GET /users  
GET /users/{id}  
PUT /users/{id}  
DELETE /users/{id}

### Courses

POST /courses  
GET /courses  
GET /courses/{id}  
PUT /courses/{id}  
DELETE /courses/{id}

### Enrollments

POST /enrollments

### Consulta Relacional

GET /users/{id}/courses
