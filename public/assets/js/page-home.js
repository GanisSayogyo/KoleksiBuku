// Page-specific JS for the home/dashboard page
document.addEventListener('DOMContentLoaded', function(){
  // Example: initialize page-only charts or behaviors
  if(window.initDashboardCharts){
    try{ window.initDashboardCharts(); }catch(e){}
  }
});
