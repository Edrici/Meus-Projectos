ALTER TABLE candidato 
ADD COLUMN periodo ENUM('manha', 'tarde', 'noite') AFTER classe;
