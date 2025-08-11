export default () => {
  return {
    authenticated: false,
    form:{
      email: '',
      password: ''
    },
    name:'',
    errorsValidate:{},
    errorAuthentication:'',
    loading: false,
    async login(){
      try {
        this.loading = true;
        const response = await fetch('/login',{
          method: 'POST',
          headers: {
            'Content-type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          },
          body: JSON.stringify(this.form)
        });

        const data = await response.json();

        if(!response.ok){
          if(response.status === 422){
            this.errorsValidate = data.errors;
            return;
          }
          throw data;
        }

        confetti({
        particleCount: 100,
        spread: 70,
        origin: { y: 0.6 }
      });

        this.authenticated = true;

        this.name = data.name;

        console.log(data);
      } catch (error) {
        if(error?.message){
          this.errorAuthentication = error.message;
        }
        console.log(error);
      } finally {
        this.loading = false;
      }
    }
  }
}