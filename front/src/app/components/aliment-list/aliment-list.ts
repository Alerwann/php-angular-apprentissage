import { Component } from '@angular/core';
import { BoardAliment } from './board-aliment/board-aliment';
import { FormAdd } from './form-add/form-add';

@Component({
  selector: 'app-aliment-list',
  imports: [BoardAliment, FormAdd],
  templateUrl: './aliment-list.html',
  styleUrl: './aliment-list.css',
})
export class AlimentList {
  board: any;
}
