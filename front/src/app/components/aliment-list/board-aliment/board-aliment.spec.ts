import { ComponentFixture, TestBed } from '@angular/core/testing';

import { BoardAliment } from './board-aliment';

describe('BoardAliment', () => {
  let component: BoardAliment;
  let fixture: ComponentFixture<BoardAliment>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [BoardAliment],
    }).compileComponents();

    fixture = TestBed.createComponent(BoardAliment);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
