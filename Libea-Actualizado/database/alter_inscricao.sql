ALTER TABLE inscricao 
ADD COLUMN codigo_inscricao VARCHAR(10) UNIQUE NOT NULL,
ADD COLUMN comprovativo_pagamento VARCHAR(500) NULL,
ADD COLUMN data_pagamento DATETIME NULL,
ADD COLUMN estado_pagamento ENUM('pendente', 'pago', 'rejeitado') DEFAULT 'pendente';
