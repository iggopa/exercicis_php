<?php

class Client {

  public function __construct(
    private string $nom,
    private string $cognoms,
    private string $correu,
    private string $telefon = '',
    private string $poblacio = '',
  )
  {}

  public function getNom(): string {
    return $this->nom;
  }

  public function getCognoms(): string {
    return $this->cognoms;
  }

  public function getCorreu(): string {
    return $this->correu;
  }

  public function getTelefon(): string {
    return $this->telefon;
  }

  public function getPoblacio(): string {
    return $this->poblacio;
  }

  /**
   * El nom i els cognoms, junts.
   * 
   * @return string Nom complet
   */
  public function nomComplet(): string {
    return $this->nom . ' ' . $this->cognoms;
  }

  public function inicials(): string {
    $i1 = mb_substr($this->nom, 0, 1);
    $i2 = mb_substr($this->cognoms, 0, 1);

    return mb_strtoupper($i1 . $i2);
  }

  public function teTelefon(): bool {
    return trim($this->telefon) !== '';
  }

  public function toArray(): array {
    return [
      'nom' => $this->nom,
      'cognoms' => $this->cognoms,
      'correu' => $this->correu,
      'telefon' => $this->telefon,
      'poblacio' => $this->poblacio,
    ];
  }

  public static function desDeArray(array $dades): self {
    return new self(
      $dades['nom'] ?? '',
      $dades['cognoms'] ?? '',
      $dades['correu'] ?? '',
      $dades['telefon'] ?? '',
      $dades['poblacio'] ?? ''
    );
  }
}