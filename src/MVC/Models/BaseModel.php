<?php

declare(strict_types=1);

namespace TallerPHP\MVC\Models;

/**
 * Clase base para todos los modelos
 * Proporciona funcionalidad común para el manejo de datos
 */
abstract class BaseModel
{
    protected array $data = [];
    protected array $validationRules = [];
    protected array $errors = [];

    /**
     * Constructor que inicializa el modelo con datos
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Obtiene un valor por su clave
     */
    public function get(string $key): mixed
    {
        return $this->data[$key] ?? null;
    }

    /**
     * Establece un valor por su clave
     */
    public function set(string $key, mixed $value): self
    {
        $this->data[$key] = $value;
        return $this;
    }

    /**
     * Obtiene todos los datos
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Valida los datos según las reglas definidas
     */
    public function validate(): bool
    {
        $this->errors = [];
        
        foreach ($this->validationRules as $field => $rules) {
            $value = $this->get($field);
            
            foreach ($rules as $rule) {
                if (!$this->validateRule($field, $value, $rule)) {
                    break; // Para en la primera regla que falla
                }
            }
        }
        
        return empty($this->errors);
    }

    /**
     * Obtiene los errores de validación
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Valida una regla específica
     */
    protected function validateRule(string $field, mixed $value, string $rule): bool
    {
        switch ($rule) {
            case 'required':
                if (empty($value)) {
                    $this->errors[$field] = "El campo {$field} es requerido";
                    return false;
                }
                break;
                
            case 'numeric':
                if (!is_numeric($value)) {
                    $this->errors[$field] = "El campo {$field} debe ser numérico";
                    return false;
                }
                break;
                
            case 'positive':
                if (!is_numeric($value) || $value <= 0) {
                    $this->errors[$field] = "El campo {$field} debe ser un número positivo";
                    return false;
                }
                break;
                
            case 'string':
                if (!is_string($value)) {
                    $this->errors[$field] = "El campo {$field} debe ser una cadena de texto";
                    return false;
                }
                break;
        }
        
        return true;
    }

    /**
     * Convierte el modelo a array
     */
    public function toArray(): array
    {
        return $this->data;
    }

    /**
     * Convierte el modelo a JSON
     */
    public function toJson(): string
    {
        return json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Métodos abstractos que deben implementar las clases hijas
     */
    abstract public function save(): bool;
    abstract public static function find(int $id): ?self;
    abstract public static function findAll(): array;
    abstract public function delete(): bool;
}
