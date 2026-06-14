import { ChangeDetectorRef, Component, inject, NgZone, OnInit } from '@angular/core';
import { AlimentService } from '../../../services/aliment.service';
import { Aliment } from '../../../models/aliment.model';

@Component({
  selector: 'app-board-aliment',
  imports: [],
  templateUrl: './board-aliment.html',
  styleUrl: './board-aliment.css',
})
export class BoardAliment implements OnInit {
  private alimentService = inject(AlimentService);
  private cdr = inject(ChangeDetectorRef);
  public listAliments: Aliment[] = [];
  private zone = inject(NgZone);

  ngOnInit(): void {
    // Le board écoute les changements en continu
    this.alimentService.aliments$.subscribe((aliments) => {
      this.listAliments = aliments;
      this.cdr.detectChanges();
    });

    this.alimentService.getAliments().subscribe();
  }

  public loadAliments(): void {
    this.zone.run(() => {
      this.alimentService.getAliments().subscribe({
        next: (response) => {
          if (response.success) {
            this.listAliments = response.data ?? [];

            this.cdr.detectChanges();
          }
        },
        error: (httpError) => console.error(httpError),
      });
    });
  }

  public onDelete(id: number): void {
    this.alimentService.deleteAliment(id).subscribe({
      next: (response) => {
        if (response.success) {
          this.loadAliments();
        } else {
          console.log(response.error?.message);
        }
      },
      error: (httpError) => console.log(httpError),
    });
  }
}
