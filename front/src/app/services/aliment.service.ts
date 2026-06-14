/** @format */

import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { Observable, BehaviorSubject, tap } from 'rxjs';
import { Aliment } from '../models/aliment.model';
import { ApiResponse } from '../models/response.model';

@Injectable({ providedIn: 'root' })
export class AlimentService {
  private apiUrl = 'http://localhost:8000/api/aliments';

  private alimentsSubject = new BehaviorSubject<Aliment[]>([]);
  public aliments$ = this.alimentsSubject.asObservable();

  constructor(private http: HttpClient) {}

  // GET : Pour l'affichage (reçoit un TABLEAU d'aliments dans l'enveloppe data)
  getAliments(): Observable<ApiResponse<Aliment[]>> {
    return this.http.get<ApiResponse<Aliment[]>>(`${this.apiUrl}/noms`).pipe(
      tap((response) => {
        if (response.success) {
          this.alimentsSubject.next(response.data ?? []);
        }
      }),
    );
  }

  // POST : Pour l'ajout (utilise directement le type Aliment pour le paramètre)
  addAliment(aliment: Aliment): Observable<ApiResponse<void>> {
    return this.http.post<ApiResponse<void>>(this.apiUrl, aliment).pipe(
      tap((response) => {
        if (response.success) {
          this.getAliments().subscribe(); // Force la mise à jour du flux global
        }
      }),
    );
  }

  // PUT : Modifie la quantité
  modifyQuantity(aliment: { id: number; quantity: number }): Observable<ApiResponse<void>> {
    return this.http.put<ApiResponse<void>>(`${this.apiUrl}/updatequantity`, aliment);
  }

  // DELETE : Pour la suppression (on passe l'ID dans le body)
  deleteAliment(id: number): Observable<ApiResponse<void>> {
    return this.http.delete<ApiResponse<void>>(`${this.apiUrl}/delete`, {
      body: { id },
    });
  }
}
