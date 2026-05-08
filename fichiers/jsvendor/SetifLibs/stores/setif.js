import { defineStore } from 'pinia'

export const Setif = defineStore('setif', {
  state: () => ({
    show1: false,
    show2: false,
    show3: false,
    shows: [],
    search: '',
    search2: '',
    currentHour: {},
    currentClient: {},
    tabHoraires: [
      { debut: '', fin: '' },
      { debut: '', fin: '' },
    ]
  }),

  actions: {

    initSetif() {
      this.show1 = false;
      this.show2 = false;
      this.show3 = false;
      this.search = '';
      this.search2 = '';
    },

    openModal() {
      this.show2 = true;
      this.tabHoraires = [
        { debut: '', fin: '' },
        { debut: '', fin: '' },
      ];
    },

    openModal1(hour) {
      this.show1 = true;
      this.currentHour = hour;
    },

    openModal2(hour) {
      this.show3 = true;
      this.currentHour = hour;
    },

    addLigne() {
      this.tabHoraires.push({ debut: '', fin: '' });
    },

    removeLigne(index) {
      if (this.tabHoraires.length > 1) {
        this.tabHoraires.splice(index, 1);
      }
    },

  }
})