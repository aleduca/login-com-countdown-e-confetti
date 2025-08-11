export default (count, redirect = null) => {
  return {
    count,
    init(){
      let intervalId = setInterval(() => {
          if(this.count === 0){
            clearInterval(intervalId);
            if(redirect){
              window.location.href = redirect;
            }
            return;
          }

          this.count--;
      }, 1000);
    }
  }
}