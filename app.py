from flask import Flask,render_template,request
import numpy as np
import joblib

model=joblib.load("knnmodel.pkl")

app=Flask( __name__)

@app.route('/')
def index():
    return render_template('cropform.html')

@app.route('/predict',methods=['GET','POST'])
def prediction():
    
    testdata=[float(x) for x in request.form.values() ]
    
    #Above techinque is known as List comprehension
    
    print(testdata)
    
    td=np.array([testdata])
    
    pred=model.predict( td )
    
    result=f"Predicted face is : {pred[0]}"
    
    return render_template('cropform.html',res=result)
    


if __name__=='__main__':
    
    app.run(debug=True)
