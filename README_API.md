### 1. Listar Clubes (GET)

**Listar todos os clubes:**
```
GET /clube/api.php
```

**Buscar clube específico por ID:**
```
GET /clube/api.php?id=1
```

**Resposta de sucesso:**
```json
{
    "status": "success",
    "data": [
        {
            "id": 1,
            "nome": "Flamengo",
            "cidade": "Rio de Janeiro",
            "estado": "RJ",
            "fundacao": "1895-11-17",
            "estadio": "Maracanã",
            "capacidade_estadio": 78838,
            "tecnico": "Tite",
            "presidente": "Rodolfo Landim",
            "site_oficial": "https://www.flamengo.com.br",
            "created_at": "2024-01-01 10:00:00",
            "updated_at": "2024-01-01 10:00:00"
        }
    ],
    "total": 1
}
```

### 2. Criar Clube (POST)

```
POST /clube/api.php
Content-Type: application/json
```

**Corpo da requisição:**
```json
{
    "nome": "Vasco da Gama",
    "cidade": "Rio de Janeiro",
    "estado": "RJ",
    "fundacao": "1898-08-21",
    "estadio": "São Januário",
    "capacidade_estadio": 21880,
    "tecnico": "Ramon Menezes",
    "presidente": "Pedrinho",
    "site_oficial": "https://www.vasco.com.br"
}
```

**Resposta de sucesso:**
```json
{
    "status": "success",
    "message": "Clube criado com sucesso",
    "data": {
        "id": 6
    }
}
```

### 3. Atualizar Clube (PUT)

```
PUT /clube/api.php?id=1
Content-Type: application/json
```

**Corpo da requisição:**
```json
{
    "nome": "Flamengo",
    "cidade": "Rio de Janeiro",
    "estado": "RJ",
    "fundacao": "1895-11-17",
    "estadio": "Maracanã",
    "capacidade_estadio": 78838,
    "tecnico": "Tite",
    "presidente": "Rodolfo Landim",
    "site_oficial": "https://www.flamengo.com.br"
}
```

**Resposta de sucesso:**
```json
{
    "status": "success",
    "message": "Clube atualizado com sucesso"
}
```

### 4. Excluir Clube (DELETE)

```
DELETE /clube/api.php?id=1
```

**Resposta de sucesso:**
```json
{
    "status": "success",
    "message": "Clube excluído com sucesso"
}
```
